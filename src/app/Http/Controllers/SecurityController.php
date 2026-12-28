<?php

namespace App\Http\Controllers;

use App\Models\Vulnerability;
use App\Models\UptimeIncident;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function index()
    {
        $vulns           = Vulnerability::orderByRaw("CASE severity WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")->orderBy('found_at')->get();
        $criticalOpen    = Vulnerability::critical()->open()->count();
        $highOpen        = Vulnerability::where('severity','high')->open()->count();
        $avgClosureDays  = Vulnerability::whereIn('severity',['critical','high'])->where('status','closed')->whereNotNull('closed_at')->get()->avg(fn($v)=>$v->age_days) ?? 0;
        $totalThisMonth  = Vulnerability::whereMonth('created_at',now()->month)->count();
        $accessLogs      = UptimeIncident::latest()->limit(10)->get();

        return view('security.index', compact('vulns','criticalOpen','highOpen','avgClosureDays','totalThisMonth','accessLogs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:200',
            'system'   => 'required|string',
            'severity' => 'required|in:critical,high,medium,low',
            'found_at' => 'required|date',
            'notes'    => 'nullable|string',
        ]);
        Vulnerability::create($data + ['status'=>'open','assigned_to'=>'Fitrah']);
        return back()->with('success','Kerentanan ditambahkan');
    }

    public function update(Request $request, Vulnerability $vulnerability)
    {
        $vulnerability->update($request->only(['title','system','severity','status','notes']));
        return back()->with('success','Kerentanan diperbarui');
    }

    public function destroy(Vulnerability $vulnerability)
    {
        $vulnerability->delete();
        return back()->with('success','Kerentanan dihapus');
    }

    public function close(Vulnerability $vulnerability)
    {
        $vulnerability->update(['status'=>'closed','closed_at'=>now()]);
        return back()->with('success',"Kerentanan '{$vulnerability->title}' ditutup");
    }
}
