<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Release;
use App\Models\UptimeIncident;
use App\Models\Vulnerability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * WebhookController
 *
 * Menerima event dari repo eksternal (Career RC3ID, SiGaP TB, dsb.)
 * dan mencatatnya ke database IT Work Hub.
 *
 * Semua endpoint dilindungi VerifyWebhookToken middleware.
 */
class WebhookController extends Controller
{
    // ── 1. Deploy event dari GitHub Actions ──────────────────────────────────
    // POST /api/webhook/deploy
    // Dipanggil oleh GitHub Actions repo Career RC3ID / SiGaP TB setelah deploy
    public function deploy(Request $request)
    {
        $data = $request->validate([
            'version'    => 'required|string',
            'system'     => 'required|string',
            'status'     => 'required|in:success,failed,rolled_back',
            'git_commit' => 'nullable|string',
            'git_tag'    => 'nullable|string',
            'actor'      => 'nullable|string',
            'details'    => 'nullable|string',
        ]);

        $release = Release::firstOrNew(['version' => $data['version'], 'system' => $data['system']]);
        $release->fill([
            'type'                => 'feature',
            'git_tag'             => $data['git_tag'] ?? $data['git_commit'] ?? null,
            'step_unit_test'      => true,
            'step_staging'        => true,
            'step_approved'       => true,   // solo mode
            'step_deployed'       => $data['status'] === 'success',
            'step_release_notes'  => false,
            'step_docs_updated'   => false,
            'status'              => match($data['status']) {
                'success'      => 'production',
                'rolled_back'  => 'rolled_back',
                default        => 'draft',
            },
            'deployed_at'  => $data['status'] === 'success' ? now() : null,
            'notes'        => $data['details'] ?? null,
        ]);
        $release->save();

        // Kalau deploy gagal — buat tiket otomatis
        if ($data['status'] === 'failed') {
            Ticket::create([
                'title'         => "[AUTO] Deploy {$data['version']} gagal di {$data['system']}",
                'description'   => $data['details'] ?? 'Deploy gagal dari GitHub Actions.',
                'system'        => $data['system'],
                'requester'     => $data['actor'] ?? 'GitHub Actions',
                'priority'      => 'high',
                'status'        => 'todo',
                'type'          => 'bug',
                'task_category' => 6,
            ]);
        }

        Log::info("[Webhook] Deploy event: {$data['system']} {$data['version']} → {$data['status']}");

        return response()->json([
            'message' => 'Deploy event dicatat',
            'release' => $release->only(['id','version','system','status']),
        ]);
    }

    // ── 2. Error / exception dari aplikasi produksi ───────────────────────────
    // POST /api/webhook/error
    // Dipanggil oleh exception handler di Career RC3ID / SiGaP TB
    public function error(Request $request)
    {
        $data = $request->validate([
            'system'      => 'required|string',
            'message'     => 'required|string',
            'severity'    => 'in:critical,high,medium,low',
            'url'         => 'nullable|string',
            'stack_trace' => 'nullable|string',
            'user_agent'  => 'nullable|string',
        ]);

        $severity = $data['severity'] ?? 'medium';

        // Buat vulnerability / kerentanan baru
        $vuln = Vulnerability::create([
            'title'       => "[AUTO] Error: " . \Str::limit($data['message'], 80),
            'system'      => $data['system'],
            'severity'    => $severity,
            'status'      => 'open',
            'found_at'    => today(),
            'assigned_to' => 'Fitrah',
            'notes'       => implode("\n", array_filter([
                $data['url'] ?? null,
                $data['stack_trace'] ? substr($data['stack_trace'], 0, 500) : null,
            ])),
        ]);

        // Kalau critical — buat tiket juga supaya masuk "My Day"
        if ($severity === 'critical') {
            Ticket::create([
                'title'         => "[AUTO] Critical error di {$data['system']}: " . \Str::limit($data['message'], 60),
                'description'   => $data['stack_trace'] ?? $data['message'],
                'system'        => $data['system'],
                'requester'     => 'Error Monitor',
                'priority'      => 'high',
                'status'        => 'todo',
                'type'          => 'bug',
                'task_category' => 2,
            ]);
        }

        Log::warning("[Webhook] Error event: {$data['system']} — {$data['message']}");

        return response()->json([
            'message'           => 'Error dicatat',
            'vulnerability_id'  => $vuln->id,
        ]);
    }

    // ── 3. Uptime / downtime report ───────────────────────────────────────────
    // POST /api/webhook/uptime
    // Dipanggil oleh UptimeRobot / monitor di server
    public function uptime(Request $request)
    {
        $data = $request->validate([
            'system'      => 'required|string',
            'status'      => 'required|in:up,down,degraded',
            'response_ms' => 'nullable|integer',
            'message'     => 'nullable|string',
        ]);

        if ($data['status'] !== 'up') {
            // Cek apakah insiden sudah ada yang open
            $existing = UptimeIncident::where('system', $data['system'])
                ->where('status', 'open')
                ->latest()
                ->first();

            if (!$existing) {
                UptimeIncident::create([
                    'system'      => $data['system'],
                    'description' => $data['message'] ?? "Status {$data['status']}",
                    'status'      => 'open',
                    'occurred_at' => now(),
                ]);

                Log::warning("[Webhook] Downtime: {$data['system']} → {$data['status']}");
            }
        } else {
            // Tutup insiden yang open jika sistem sudah up lagi
            UptimeIncident::where('system', $data['system'])
                ->where('status', 'open')
                ->each(fn ($inc) => $inc->resolve());
        }

        return response()->json(['message' => 'Uptime event dicatat', 'status' => $data['status']]);
    }

    // ── 4. Tiket dari form pelaporan internal ─────────────────────────────────
    // POST /api/webhook/ticket
    // Dipanggil form laporan di Career RC3ID / SiGaP TB
    public function ticket(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'system'      => 'required|string',
            'requester'   => 'nullable|string',
            'priority'    => 'in:low,medium,high',
            'type'        => 'in:bug,feature,content,access',
        ]);

        $ticket = Ticket::create([
            'title'         => $data['title'],
            'description'   => $data['description'] ?? null,
            'system'        => $data['system'],
            'requester'     => $data['requester'] ?? 'Pelapor eksternal',
            'priority'      => $data['priority'] ?? 'medium',
            'status'        => 'todo',
            'type'          => $data['type'] ?? 'bug',
            'task_category' => 2,
        ]);

        Log::info("[Webhook] Tiket baru dari {$data['system']}: {$ticket->code}");

        return response()->json([
            'message'     => 'Tiket dibuat',
            'ticket_code' => $ticket->code,
            'ticket_id'   => $ticket->id,
        ], 201);
    }
}
