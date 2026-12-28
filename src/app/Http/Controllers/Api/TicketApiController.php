<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    // GET /api/tickets
    public function index(Request $request)
    {
        $tickets = Ticket::query()
            ->when($request->status, fn($q,$v) => $q->where('status', $v))
            ->when($request->system, fn($q,$v) => $q->where('system', $v))
            ->when($request->priority, fn($q,$v) => $q->where('priority', $v))
            ->orderByRaw("CASE status WHEN 'doing' THEN 1 WHEN 'todo' THEN 2 WHEN 'backlog' THEN 3 ELSE 4 END")
            ->orderBy('due_date')
            ->get();

        // KPI on-time bulan ini
        $thisMonth  = Ticket::thisMonth()->where('status','done')->count();
        $onTime     = Ticket::thisMonth()->where('status','done')
                        ->whereColumn('completed_at','<=','due_date')->count();
        $onTimePct  = $thisMonth > 0 ? round(($onTime / $thisMonth) * 100) : 0;

        return response()->json([
            'tickets'       => $tickets,
            'kpi_on_time'   => ['done'=>$thisMonth,'on_time'=>$onTime,'pct'=>$onTimePct],
            'overdue_count' => Ticket::overdue()->count(),
        ]);
    }

    // POST /api/tickets
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'system'        => 'required|string',
            'requester'     => 'nullable|string',
            'priority'      => 'in:low,medium,high',
            'type'          => 'in:bug,feature,content,access',
            'due_date'      => 'nullable|date',
            'task_category' => 'integer|min:1|max:9',
        ]);

        $ticket = Ticket::create($data + ['status' => 'todo']);

        return response()->json(['ticket' => $ticket], 201);
    }

    // PATCH /api/tickets/{id}/advance
    // Solo mode: gerakkan status tanpa approval
    public function advance(Ticket $ticket)
    {
        $before = $ticket->status;
        $ticket->advance();

        return response()->json([
            'message' => "Status berubah: {$before} → {$ticket->status}",
            'ticket'  => $ticket->fresh(),
        ]);
    }

    // PATCH /api/tickets/{id}
    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->only([
            'title','description','priority','status',
            'due_date','time_spent_minutes','task_category','release_version',
        ]));

        return response()->json(['ticket' => $ticket]);
    }
}
