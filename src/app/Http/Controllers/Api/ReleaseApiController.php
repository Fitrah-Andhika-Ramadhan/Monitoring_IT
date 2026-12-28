<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Release;
use Illuminate\Http\Request;

class ReleaseApiController extends Controller
{
    // GET /api/releases
    public function index()
    {
        $releases = Release::orderByDesc('id')->get();

        $thisMonth      = Release::thisMonth()->count();
        $rollbacks      = Release::thisMonth()->where('status','rolled_back')->count();
        $rollbackRate   = $thisMonth > 0 ? round(($rollbacks / $thisMonth) * 100) : 0;

        $scheduled  = Release::thisMonth()->count();
        $onSchedule = Release::thisMonth()->whereNotNull('deployed_at')
                        ->where('status','production')->count();
        $onSchedulePct = $scheduled > 0 ? round(($onSchedule / $scheduled) * 100) : 0;

        return response()->json([
            'releases'           => $releases,
            'kpi_rollback_rate'  => ['total'=>$thisMonth,'rollbacks'=>$rollbacks,'pct'=>$rollbackRate],
            'kpi_on_schedule'    => ['total'=>$scheduled,'on_time'=>$onSchedule,'pct'=>$onSchedulePct],
        ]);
    }

    // POST /api/releases
    public function store(Request $request)
    {
        $data = $request->validate([
            'version'    => 'required|string',
            'system'     => 'required|string',
            'type'       => 'in:feature,fix,update,hotfix',
            'ticket_ids' => 'nullable|array',
            'notes'      => 'nullable|string',
        ]);

        $release = Release::create($data + ['status' => 'draft']);

        return response()->json(['release' => $release], 201);
    }

    // PATCH /api/releases/{id}/step
    // Solo mode: centang langkah checklist sendiri
    public function updateStep(Request $request, Release $release)
    {
        $data = $request->validate([
            'step' => 'required|in:unit_test,staging,deployed,release_notes,docs_updated',
            'value'=> 'required|boolean',
        ]);

        $col = "step_{$data['step']}";
        $release->$col = $data['value'];

        // Auto set deployed_at dan status
        if ($data['step'] === 'deployed' && $data['value']) {
            $release->deployed_at = now();
            $release->status      = 'production';
        }

        $release->save();

        return response()->json([
            'message'  => "Step {$data['step']} diperbarui",
            'progress' => $release->progress,
            'release'  => $release,
        ]);
    }

    // POST /api/releases/{id}/rollback
    public function rollback(Release $release)
    {
        $release->update(['status' => 'rolled_back']);

        return response()->json(['message' => "Rilis {$release->version} di-rollback", 'release' => $release]);
    }
}
