<?php

namespace App\Http\Controllers;

use App\Models\IdpStage;
use App\Models\IdpEvidence;
use Illuminate\Http\Request;

class IdpController extends Controller
{
    public function index()
    {
        $stages = IdpStage::with('evidences')->orderBy('stage_number')->get();

        $totalMonths  = 12;
        // Hitung progress dari stage yang sudah done × 3 bulan per stage
        $doneStages   = $stages->where('status','done')->count();
        $activeStage  = $stages->firstWhere('status','active');
        $currentMonth = min(($doneStages * 3) + 1, $totalMonths);
        $progressPct  = round($currentMonth / $totalMonths * 100);

        return view('idp.index', compact('stages','currentMonth','totalMonths','progressPct'));
    }

    public function updateStage(Request $request, IdpStage $stage)
    {
        $data = $request->validate(['status'=>'required|in:locked,active,done']);
        $stage->update($data);
        return back()->with('success',"Tahap {$stage->stage_number} diperbarui");
    }

    public function storeEvidence(Request $request)
    {
        $data = $request->validate([
            'idp_stage_id' => 'required|exists:idp_stages,id',
            'title'        => 'required|string|max:200',
        ]);
        IdpEvidence::create($data + ['status'=>'submitted','submitted_at'=>now()]);

        // Coba buka gate
        IdpStage::find($data['idp_stage_id'])->tryOpenGate();

        return back()->with('success','Bukti diunggah');
    }

    public function verifyEvidence(IdpEvidence $evidence)
    {
        $evidence->selfVerify(); // solo mode — verifikasi sendiri
        return back()->with('success','Bukti diverifikasi — gate akses diperiksa otomatis');
    }

    public function destroyEvidence(IdpEvidence $evidence)
    {
        $evidence->delete();
        return back()->with('success','Bukti dihapus');
    }
}
