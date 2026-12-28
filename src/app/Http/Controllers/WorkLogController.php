<?php

namespace App\Http\Controllers;

use App\Models\WorkLog;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'activity'         => 'required|string|max:200',
            'task_category'    => 'required|integer|min:1|max:9',
            'duration_minutes' => 'required|integer|min:1',
            'log_date'         => 'required|date',
            'ticket_code'      => 'nullable|string|max:20',
        ]);
        WorkLog::create($data + ['confirmed'=>false]);
        if ($request->wantsJson()) return response()->json(['ok'=>true]);
        return back()->with('success','Log kerja disimpan');
    }

    public function update(Request $request, WorkLog $log)
    {
        $log->update($request->only(['activity','task_category','duration_minutes','ticket_code']));
        return back()->with('success','Log diperbarui');
    }

    public function destroy(WorkLog $log)
    {
        $log->delete();
        return back()->with('success','Log dihapus');
    }

    public function confirm(WorkLog $log)
    {
        $log->update(['confirmed'=>true]);
        return response()->json(['ok'=>true]);
    }
}
