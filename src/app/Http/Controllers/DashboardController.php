<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Release;
use App\Models\Vulnerability;
use App\Models\UptimeIncident;
use App\Models\WorkLog;
use App\Models\IdpStage;

class DashboardController extends Controller
{
    public function index()
    {
        // Tiket aktif (bukan done), max 5
        $activeTickets = Ticket::whereNotIn('status', ['done'])
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->limit(5)->get();

        // KPI tiket on-time bulan ini
        $doneTix   = Ticket::thisMonth()->where('status', 'done')->count();
        $onTimeTix = Ticket::thisMonth()->where('status', 'done')
                        ->whereColumn('completed_at', '<=', 'due_date')->count();
        $onTimePct = $doneTix > 0 ? round(($onTimeTix / $doneTix) * 100) : 0;

        // Rilis aktif (staging/draft)
        $activeRelease = Release::whereIn('status', ['draft', 'staging'])
            ->latest()->first();

        // Alert uptime
        $uptimeAlerts = UptimeIncident::where('status', 'open')->latest()->limit(3)->get();

        // Antrean keamanan
        $securityQueue = Vulnerability::open()
            ->orderByRaw("CASE severity WHEN 'critical' THEN 1 WHEN 'high' THEN 2 ELSE 3 END")
            ->limit(3)->get();

        // Log kerja hari ini (belum dikonfirmasi)
        $workLogDraft = WorkLog::today()->where('confirmed', false)->get();

        // IDP stages
        $idpStages = IdpStage::orderBy('stage_number')->get();
        $activeStage = $idpStages->firstWhere('status', 'active')
            ?? $idpStages->firstWhere('status', 'done');

        return view('dashboard', compact(
            'activeTickets',
            'doneTix', 'onTimeTix', 'onTimePct',
            'activeRelease',
            'uptimeAlerts',
            'securityQueue',
            'workLogDraft',
            'idpStages',
            'activeStage'
        ));
    }
}
