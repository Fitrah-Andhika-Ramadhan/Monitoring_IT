<?php

namespace App\Http\Controllers;

use App\Models\BackupTest;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        $tests    = BackupTest::latest('tested_at')->get();
        $lastTest = $tests->first();
        $thisQ    = BackupTest::thisQuarter()->where('result','pass')->exists();
        $systems  = $tests->groupBy('system');

        return view('backups.index', compact('tests','lastTest','thisQ','systems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'system'           => 'required|string',
            'result'           => 'required|in:pass,fail',
            'duration_seconds' => 'required|integer|min:0',
            'tested_at'        => 'required|date',
            'notes'            => 'nullable|string',
        ]);
        BackupTest::create($data + ['tested_by'=>'Fitrah']);
        return back()->with('success','Hasil restore test disimpan');
    }

    public function destroy(BackupTest $backup)
    {
        $backup->delete();
        return back()->with('success','Data restore test dihapus');
    }
}
