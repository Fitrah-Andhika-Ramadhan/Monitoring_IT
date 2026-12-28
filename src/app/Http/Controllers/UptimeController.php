<?php

namespace App\Http\Controllers;

use App\Models\UptimeIncident;
use App\Models\Vulnerability;
use Illuminate\Http\Request;

class UptimeController extends Controller
{
    public function index()
    {
        $systems  = ['rc3id.unpad.ac.id','career.rc3id.ac.id','sigaptb.id'];
        $incidents = UptimeIncident::latest('occurred_at')->limit(20)->get();

        $systemStats = collect($systems)->map(function($sys) use ($incidents) {
            $open     = $incidents->where('system',$sys)->where('status','open')->first();
            $downMins = $incidents->where('system',$sys)->where('status','closed')
                ->filter(fn($i) => $i->occurred_at >= now()->startOfMonth())
                ->sum('duration_minutes');
            $uptime   = round((1 - $downMins / (now()->daysInMonth * 1440)) * 100, 2);
            return ['system'=>$sys,'open'=>$open,'uptime'=>$uptime,
                    'incidents'=>$incidents->where('system',$sys)->count()];
        });

        $vulns = Vulnerability::open()->orderByRaw("CASE severity WHEN 'critical' THEN 1 WHEN 'high' THEN 2 ELSE 3 END")->get();

        return view('uptime.index', compact('systemStats','incidents','vulns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'system'      => 'required|string',
            'description' => 'required|string',
            'occurred_at' => 'required|date',
        ]);
        UptimeIncident::create($data + ['status'=>'open']);
        return back()->with('success','Insiden dicatat');
    }

    public function resolve(UptimeIncident $incident)
    {
        $incident->resolve();
        return back()->with('success','Insiden ditutup');
    }

    public function destroy(UptimeIncident $incident)
    {
        $incident->delete();
        return back()->with('success','Insiden dihapus');
    }
}
