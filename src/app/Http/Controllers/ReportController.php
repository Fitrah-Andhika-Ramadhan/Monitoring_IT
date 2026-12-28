<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Release;
use App\Models\Vulnerability;
use App\Models\BackupTest;
use App\Models\WorkLog;
use App\Models\IdpStage;

class ReportController extends Controller
{
    public function index()
    {
        // ── KPI bulan ini ────────────────────────────────
        $doneTix   = Ticket::thisMonth()->where('status','done')->count();
        $onTimeTix = Ticket::thisMonth()->where('status','done')
                        ->whereColumn('completed_at','<=','due_date')->count();
        $onTimePct = $doneTix > 0 ? round(($onTimeTix/$doneTix)*100) : 0;

        $totalRel     = Release::thisMonth()->count();
        $rollbacks    = Release::thisMonth()->where('status','rolled_back')->count();
        $rollbackRate = $totalRel > 0 ? round(($rollbacks/$totalRel)*100) : 0;
        $onSched      = Release::thisMonth()->where('status','production')->count();
        $onSchedPct   = $totalRel > 0 ? round(($onSched/$totalRel)*100) : 0;

        $criticalOpen  = Vulnerability::critical()->open()->count();
        $avgVulnAge    = Vulnerability::whereIn('severity',['critical','high'])
            ->where('status','closed')->whereNotNull('closed_at')
            ->get()->avg(fn($v) => $v->age_days) ?? 0;

        $backupPass = BackupTest::thisQuarter()->where('result','pass')->exists();

        // ABK dari log kerja
        $workLogs  = WorkLog::thisMonth()->get();
        $totalMins = $workLogs->sum('duration_minutes') ?: 1;
        $abk = collect(range(1,9))->map(fn($c) => [
            'category' => $c,
            'label'    => WorkLog::$categoryLabels[$c],
            'minutes'  => $workLogs->where('task_category',$c)->sum('duration_minutes'),
            'pct'      => round($workLogs->where('task_category',$c)->sum('duration_minutes') / $totalMins * 100),
        ]);

        $stages = IdpStage::with('evidences')->orderBy('stage_number')->get();

        return view('reports.index', compact(
            'doneTix','onTimeTix','onTimePct',
            'totalRel','rollbacks','rollbackRate','onSched','onSchedPct',
            'criticalOpen','avgVulnAge','backupPass',
            'abk','stages'
        ));
    }
}
