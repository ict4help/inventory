<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Tax;
use DB;
use Auth;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $companies = Company::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('company.index', compact('companies', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Company;

        $request->name = Request::get('name');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country = Request::get('country');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');   
        $request->email = Request::get('email');     
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->default_currency = Request::get('default_currency');
        $request->status = Request::get('status');
        $request->company_note = Request::get('company_note');
        $request->company_term = Request::get('company_term');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $companies = Company::findOrFail($id);

        return view('company.show', compact('companies'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $companies = Company::findOrFail($id);

        return view('company.edit', compact('companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Company::findOrFail($id);

        $request->name = Request::get('name');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country = Request::get('country');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');
        $request->email = Request::get('email');    
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->default_currency = Request::get('default_currency');
        $request->status = Request::get('status');
        $request->company_note = Request::get('company_note');
        $request->company_term = Request::get('company_term');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $companies = Company::findOrFail($id);

        if ($companies->created_by == Auth::user()->id OR Company::isAdmin()) {
            $companies->delete();
            return redirect()->route('company.index')->with('success', __('general.Record_Deleted'));

        }else{
        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));

        }
        
    }
}
