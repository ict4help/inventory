<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Setting;
use DB;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = DB::table('settings')->max('id');
        
        return redirect()->route('setting.edit', [$ids]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $settings = Setting::findOrFail($id);

        return view('setting.edit', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Setting::findOrFail($id);

        Request::validate([
            'cron_email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45'],
        ]);

        $request->appname = Request::get('appname'); 
        $request->license = Request::get('license');
        $request->licenseserverpath = Request::get('licenseserverpath');
        $request->imgheight = Request::get('imgheight'); 
        $request->imgwidth = Request::get('imgwidth');
        $request->sitepath = Request::get('sitepath');
        $request->cron_email = Request::get('cron_email');
        $request->showdoc = Request::get('showdoc'); 
        $request->showdescr = Request::get('showdescr');
        $request->googleanalytic = Request::get('googleanalytic');
        $request->googleanalyticstatus = Request::get('googleanalyticstatus');
        $request->menustylesheetshowstatus = Request::get('menustylesheetshowstatus');
        $request->menustylesheetshow = Request::get('menustylesheetshow');
        $request->showdonation = Request::get('showdonation');
        $request->updated_by = Auth::user()->id;

        //dd($request->license);

        $request->save();

        return redirect()->back()->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
