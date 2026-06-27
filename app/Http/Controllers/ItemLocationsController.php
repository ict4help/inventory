<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\ItemLocation;
use App\Models\User;
use DB;
use Auth;

class ItemLocationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('itemlocation.index', compact('itemlocations', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('itemlocation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new ItemLocation;

        $request->itemlocation_name = Request::get('itemlocation_name');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('itemlocation.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $itemlocation = ItemLocation::findOrFail($id);

        return view('itemlocation.show', compact('itemlocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $itemlocation = ItemLocation::findOrFail($id);

        return view('itemlocation.edit', compact('itemlocation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = ItemLocation::findOrFail($id);

        $request->itemlocation_name = Request::get('itemlocation_name');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('itemlocation.index')->with('success', __('general.Record_Updated'));
    }

    public function copyLocation($id)
    {
        // Find the itemlocation
        $itemlocation = ItemLocation::findOrFail($id);

        // Create a duplicate
        //$newItemlocation = $itemlocation->replicate();
        //$newItemlocation->save();

        // Create a duplicate
        $maxid = ItemLocation::orderBy('id', 'desc')->max('id');
        $itemlocation_name = $itemlocation->itemlocation_name . '_copied' . $maxid;
        $created_by = auth()->id();

        if (User::isAdmin()) {
            ItemLocation::create([
                'itemlocation_name' => $itemlocation_name,
                'status' => $itemlocation->status,
                'created_by' => $created_by,
                'updated_by' => $created_by,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', __('general.Record_Copied'));
        }else{
            return redirect()->back()->with('error', __('general.Copy_Not_Allowed'));
        }        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $itemlocation = ItemLocation::findOrFail($id);

        if ($itemlocation->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $itemlocation->delete();

        }else{
        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));

        }

        return redirect()->route('itemlocation.index')->with('success', __('general.Record_Deleted'));
    }
}
