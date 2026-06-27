<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Item;
use App\Models\Group;
use DB;
use Auth;

class GroupsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $groups = Group::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('group.index', compact('groups', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('group.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Group;

        $request->group_name = Request::get('group_name');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('group.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $groups = Group::findOrFail($id);

        return view('group.show', compact('groups'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $groups = Group::findOrFail($id);

        return view('group.edit', compact('groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Group::findOrFail($id);

        $request->group_name = Request::get('group_name');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('group.index')->with('success', __('general.Record_Updated'));
    }

    public function copyGroup($id)
    {
        // Find the group
        $group = Group::findOrFail($id);

        // Create a duplicate
        //$newGroup = $group->replicate();
        //$newGroup->save();

        // Create a duplicate
        $maxid = Group::orderBy('id', 'desc')->max('id');
        $group_name = $group->group_name . '_copied' . $maxid;
        $created_by = auth()->id();

        Group::create([
            'group_name' => $group_name,
            'status' => $group->status,
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', __('general.Record_Copied'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $group = Group::findOrFail($id);

        if ($group->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $group->delete();

        }else{
        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));

        }

        return redirect()->route('group.index')->with('success', __('general.Record_Deleted'));
    }
}
