<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $columns = [
            'backlog' => Ticket::where('status','backlog')->orderBy('due_date')->get(),
            'todo'    => Ticket::where('status','todo')->orderBy('due_date')->get(),
            'doing'   => Ticket::where('status','doing')->orderBy('due_date')->get(),
            'done'    => Ticket::where('status','done')->latest('completed_at')->limit(10)->get(),
        ];
        $doneTix   = Ticket::thisMonth()->where('status','done')->count();
        $onTimeTix = Ticket::thisMonth()->where('status','done')
                        ->whereColumn('completed_at','<=','due_date')->count();
        $onTimePct = $doneTix > 0 ? round(($onTimeTix/$doneTix)*100) : 0;
        $overdue   = Ticket::overdue()->count();

        return view('tickets.index', compact('columns','doneTix','onTimeTix','onTimePct','overdue'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'system'        => 'required|string',
            'requester'     => 'nullable|string|max:100',
            'priority'      => 'required|in:low,medium,high',
            'type'          => 'required|in:bug,feature,content,access',
            'due_date'      => 'nullable|date',
            'task_category' => 'required|integer|min:1|max:9',
        ]);
        Ticket::create($data + ['status'=>'todo']);
        return back()->with('success','Tiket berhasil dibuat');
    }

    public function show(Ticket $ticket)
    {
        return response()->json($ticket);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'title'         => 'sometimes|string|max:200',
            'description'   => 'nullable|string',
            'system'        => 'sometimes|string',
            'requester'     => 'nullable|string',
            'priority'      => 'sometimes|in:low,medium,high',
            'status'        => 'sometimes|in:backlog,todo,doing,done',
            'type'          => 'sometimes|in:bug,feature,content,access',
            'due_date'      => 'nullable|date',
            'task_category' => 'sometimes|integer|min:1|max:9',
            'time_spent_minutes' => 'sometimes|integer|min:0',
        ]);
        if (isset($data['status']) && $data['status']==='done' && !$ticket->completed_at) {
            $data['completed_at'] = now();
        }
        if (isset($data['status']) && $data['status']==='doing' && !$ticket->started_at) {
            $data['started_at'] = now();
        }
        $ticket->update($data);
        if ($request->wantsJson()) return response()->json($ticket);
        return back()->with('success','Tiket diperbarui');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return back()->with('success','Tiket dihapus');
    }

    // PATCH /tickets/{ticket}/move — drag & drop kanban
    public function move(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['status'=>'required|in:backlog,todo,doing,done']);
        if ($data['status']==='done' && !$ticket->completed_at) $data['completed_at'] = now();
        if ($data['status']==='doing' && !$ticket->started_at)  $data['started_at']   = now();
        $ticket->update($data);
        return response()->json(['ok'=>true,'ticket'=>$ticket]);
    }
}
