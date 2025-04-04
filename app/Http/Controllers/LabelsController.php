<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Label;
use DB;
use Auth;

class LabelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $labels = Label::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('label.index', compact('labels', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $createdBy = Auth::user()->id;

        return view('label.create', compact('createdBy'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Label::create(Request::all());

        return redirect()->route('label.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $labels = Label::findOrFail($id);

        return view('label.show', compact('labels'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $labels = Label::findOrFail($id);

        return view('label.edit', compact('labels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $labels = Label::findOrFail($id);
        $labels->update(Request::all());

        //return redirect()->route('label.index')->with('success', __('general.Record_Updated'));
        return redirect()->back()->with('success', __('general.Record_Updated'));
    }

    public function copyLabel($id)
    {
        // Find the label
        $label = Label::findOrFail($id);

        // Create a duplicate
        $newLabel = $label->replicate();
        $newLabel->save();

        return redirect()->back()->with('success', __('general.Record_Copied'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $labels = Label::findOrFail($id);

        $labels->delete();

        return redirect()->route('label.index')->with('success', __('general.Record_Deleted'));
    }
}
