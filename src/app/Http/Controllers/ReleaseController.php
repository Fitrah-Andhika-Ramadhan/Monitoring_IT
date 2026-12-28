<?php

namespace App\Http\Controllers;

use App\Models\Release;
use Illuminate\Http\Request;

class ReleaseController extends Controller
{
    public function index()
    {
        $releases      = Release::latest()->get();
        $activeRelease = $releases->whereIn('status',['draft','staging'])->first();
        $thisMonth     = Release::thisMonth()->count();
        $rollbacks     = Release::thisMonth()->where('status','rolled_back')->count();
        $rollbackRate  = $thisMonth > 0 ? round(($rollbacks/$thisMonth)*100) : 0;
        $onSchedule    = Release::thisMonth()->where('status','production')->count();
        $onSchedulePct = $thisMonth > 0 ? round(($onSchedule/$thisMonth)*100) : 0;

        return view('releases.index', compact(
            'releases','activeRelease','thisMonth','rollbacks',
            'rollbackRate','onSchedule','onSchedulePct'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'version' => 'required|string|max:20',
            'system'  => 'required|string|max:100',
            'type'    => 'required|in:feature,fix,update,hotfix',
            'notes'   => 'nullable|string',
        ]);
        Release::create($data + ['status'=>'draft']);
        return back()->with('success',"Rilis {$data['version']} dibuat");
    }

    public function update(Request $request, Release $release)
    {
        $release->update($request->only(['version','system','type','notes','git_tag']));
        return back()->with('success','Rilis diperbarui');
    }

    public function destroy(Release $release)
    {
        $release->delete();
        return back()->with('success','Rilis dihapus');
    }

    public function updateStep(Request $request, Release $release)
    {
        $data = $request->validate([
            'step'  => 'required|in:unit_test,staging,deployed,release_notes,docs_updated',
            'value' => 'required|boolean',
        ]);
        $col = "step_{$data['step']}";
        $release->$col = $data['value'];
        if ($data['step']==='deployed' && $data['value']) {
            $release->deployed_at = now();
            $release->status      = 'production';
        }
        $release->save();
        return response()->json(['ok'=>true,'progress'=>$release->progress,'release'=>$release]);
    }

    public function rollback(Release $release)
    {
        $release->update(['status'=>'rolled_back']);
        return back()->with('success',"Rilis {$release->version} di-rollback");
    }
}
