<?php

namespace App\Http\Controllers;

use App\Models\IdpStage;

class IdpController extends Controller
{
    public function index()
    {
        $stages = IdpStage::with('evidences')->orderBy('stage_number')->get();

        $totalMonths    = 12;
        $currentMonth   = 1; // akan diupdate manual saat IDP berjalan
        $progressPct    = round(($currentMonth / $totalMonths) * 100);
        $currentStage   = $stages->firstWhere('status', 'active')
            ?? $stages->first();

        return view('idp.index', compact('stages', 'currentMonth', 'totalMonths', 'progressPct', 'currentStage'));
    }
}
