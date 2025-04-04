<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();
        $itemlocationscount = ItemLocation::orderBy('id', 'desc')->count();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');
        //dd($items);

        return view('home', compact('items', 'itemscount', 'groups', 'groupscount', 'labels', 'labelscount', 'itemlocations', 'itemlocationscount', 'iconview', 'iconedit', 'icondelete'));
    }
}
