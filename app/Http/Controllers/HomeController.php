<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Item;
use App\Models\Company;
use App\Models\Group;
use App\Models\Unit;
use App\Models\Label;
use App\Models\ItemLocation;
use DB;
use Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $items = Item::orderBy('id', 'desc')->get()->take(6);
        $itemscount = Item::orderBy('id', 'desc')->count();
        $groups = Group::orderBy('id', 'desc')->get()->take(6);
        $groupscount = Group::orderBy('id', 'desc')->count();
        $labels = Label::orderBy('id', 'desc')->get()->take(6);
        $labelscount = Label::orderBy('id', 'desc')->count();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get()->take(6);
        $itemlocationscount = ItemLocation::orderBy('id', 'desc')->count();
        $companiescount = Company::orderBy('id', 'desc')->get()->count();
        $userscount = User::orderBy('id', 'desc')->get()->count();

        $items_All = Item::orderBy('id', 'desc')->count();
        $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
        $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
        $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
        // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');
        //dd($items);

        return view('home', compact('items', 'itemscount', 'groups', 'groupscount', 'labels', 'labelscount', 'itemlocations', 'itemlocationscount', 'companiescount', 'userscount', 'items_All', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateUserProfile(Request $request)
    {
        //

        $passwordcheck = Request::get('password');
        //dd($passwordcheck);

        if (!$passwordcheck) {
                $user = User::where('id', Auth::user()->id)->update([
                // 'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }else{
            $user = User::where('id', Auth::user()->id)->update([
                // 'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'password' => Hash::make(Request::get('password')),
                'updated_by' => Auth::user()->id,
            ]);
        }

        return redirect()->back()->with('success', __('general.Record_Updated'));
    }
}
