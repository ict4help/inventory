<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Item;
use App\Models\Company;
use App\Models\Group;
use App\Models\Unit;
use App\Models\ItemLocation;
use DB;
use Auth;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $items = Item::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('item.index', compact('items', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $groups = Group::orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();

        return view('item.create', compact('companies', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Item;

        $request->item_name = Request::get('item_name');
        $request->item_code = Request::get('item_code');
        $request->item_serial = Request::get('item_serial');
        $request->item_description = Request::get('item_description');
        $request->item_producer = Request::get('item_producer');
        $request->price = Request::get('price');
        $request->unit_id = Request::get('unit_id');        
        $request->group_id = Request::get('group_id');
        $request->location_id = Request::get('location_id');
        $request->warranty = Request::get('warranty');
        $request->warranty_lifetime = Request::get('warranty_lifetime');
        $request->warranty_expires = Request::get('warranty_expires');
        $request->warranty_details = Request::get('warranty_details');
        $request->item_sold_to = Request::get('item_sold_to');
        $request->item_sold_date = Request::get('item_sold_date');        
        $request->item_sold_price = Request::get('item_sold_price');
        $request->item_note = Request::get('item_note');        
        $request->status = Request::get('status');        
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemGroupStore(Request $request)
    {
        //
        $groupname = Request::get('group_name');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        Group::orderBy('id', 'desc')->insert(['group_name' => $groupname, 'status' => $status, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    public function copyItem($id)
    {
        // Find the item
        $item = Item::findOrFail($id);

        // Create a duplicate
        $newItem = $item->replicate();
        $newItem->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Copied'));
    }

    public function getItemDetails($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'id' => $item->id,
            'name' => $item->item_name,
            'itemcode' => $item->item_code,
            'itemserial' => $item->item_serial,
            'location_id' => $item->location_id, // Store ID
            'itemlocation' => $item->itemLocation ? $item->itemLocation->itemlocation_name : 'Unknown', // Get Name
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $items = Item::findOrFail($id);
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::where('status', 'Active')->orderBy('id', 'desc')->get();
        $groups = Group::where('status', 'Active')->orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('item.show', compact('items', 'companies', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $items = Item::findOrFail($id);
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $groups = Group::orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();

        return view('item.edit', compact('items', 'companies', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Item::findOrFail($id);

        $request->item_name = Request::get('item_name');
        $request->item_code = Request::get('item_code');
        $request->item_serial = Request::get('item_serial');
        $request->item_description = Request::get('item_description');
        $request->item_producer = Request::get('item_producer');
        $request->price = Request::get('price');
        $request->unit_id = Request::get('unit_id');        
        $request->group_id = Request::get('group_id');
        $request->location_id = Request::get('location_id');
        $request->warranty = Request::get('warranty');
        $request->warranty_lifetime = Request::get('warranty_lifetime');
        $request->warranty_expires = Request::get('warranty_expires');
        $request->warranty_details = Request::get('warranty_details');
        $request->item_sold_to = Request::get('item_sold_to');
        $request->item_sold_date = Request::get('item_sold_date');        
        $request->item_sold_price = Request::get('item_sold_price');
        $request->item_note = Request::get('item_note');        
        $request->status = Request::get('status');          
        $request->updated_by = Auth::user()->id;

        //dd($request->warranty_expires);

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $taxes = Item::findOrFail($id);

        $taxes->delete();

        return redirect()->route('item.index')->with('success', __('Deleted Successfully'));
    }
}
