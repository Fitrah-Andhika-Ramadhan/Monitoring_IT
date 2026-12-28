<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UptimeIncident;
use Illuminate\Http\Request;

class UptimeApiController extends Controller
{
    // GET /api/uptime — status semua sistem
    public function index()
    {
        $systems = ['rc3id.unpad.ac.id', 'career.rc3id.ac.id', 'sigaptb.id'];

        $data = collect($systems)->map(function ($system) {
            $openIncident = UptimeIncident::where('system', $system)
                ->where('status', 'open')->latest()->first();

            $totalMinutesDown = UptimeIncident::where('system', $system)
                ->where('status', 'closed')
                ->whereMonth('occurred_at', now()->month)
                ->sum('duration_minutes');

            $minutesInMonth = now()->daysInMonth * 24 * 60;
            $uptime = round((1 - ($totalMinutesDown / $minutesInMonth)) * 100, 2);

            return [
                'system'        => $system,
                'status'        => $openIncident ? 'down' : 'up',
                'uptime_pct'    => $uptime,
                'open_incident' => $openIncident?->description,
                'incidents_count' => UptimeIncident::where('system', $system)
                    ->whereMonth('occurred_at', now()->month)->count(),
            ];
        });

        return response()->json(['systems' => $data]);
    }

    // GET /api/uptime/incidents
    public function incidents()
    {
        return response()->json([
            'incidents' => UptimeIncident::latest('occurred_at')
                ->limit(20)
                ->get(['id','system','description','status','duration_minutes','occurred_at','resolved_at'])
        ]);
    }
}
