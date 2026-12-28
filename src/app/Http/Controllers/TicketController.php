<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $columns = [
            'backlog' => Ticket::where('status', 'backlog')->orderBy('due_date')->get(),
            'todo'    => Ticket::where('status', 'todo')->orderBy('due_date')->get(),
            'doing'   => Ticket::where('status', 'doing')->orderBy('due_date')->get(),
            'done'    => Ticket::where('status', 'done')->latest('completed_at')->limit(10)->get(),
        ];

        $doneTix   = Ticket::thisMonth()->where('status', 'done')->count();
        $onTimeTix = Ticket::thisMonth()->where('status', 'done')
                        ->whereColumn('completed_at', '<=', 'due_date')->count();
        $onTimePct = $doneTix > 0 ? round(($onTimeTix / $doneTix) * 100) : 0;

        return view('tickets.index', compact('columns', 'doneTix', 'onTimeTix', 'onTimePct'));
    }
}
