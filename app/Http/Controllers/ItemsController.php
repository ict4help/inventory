<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\Rules;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItemsImport;
use App\Exports\ItemsTemplateExport;
use App\Models\Item;
use App\Models\Company;
use App\Models\Group;
use App\Models\Unit;
use App\Models\UnitMeasure;
use App\Models\ItemLocation;
use DNS1D;
use DNS2D;
use DB;
use Auth;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
        $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
        $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
        // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        //dd($items_Warning);

        return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $items_Selection = Request::get('selection'); // This gets the value of 'selection' from the form submission
        // Check if the selection is set to "Warning"
        if ($items_Selection === __('general.Warning')) {
            // Adjust the query based on the 'selection' condition
            $items = Item::where(function ($query) {
                $query->whereRaw('item_per_unit - stock_alert = 0')
                      ->orWhereRaw('item_per_unit - stock_alert = 1');
            })->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too
            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }elseif ($items_Selection === __('general.Alert')) {
            // Adjust the query based on the 'selection' condition
            $items = Item::where(function ($query) {
            $query->whereColumn('item_per_unit', '<', 'stock_alert');})->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too

            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }else{
            $items = Item::where('status', $items_Selection)->orderBy('id', 'desc')->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too

            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }

    }

    /**
     * Display a listing of the resource by DashboardFilterTop.
     */
    public function indexFilterTop($filterTop)
    {
        //
        if ($filterTop == 'All') {
            $items = Item::orderBy('id', 'desc')->get();
        }
        elseif ($filterTop == __('general.Active')) {
            $items = Item::where('status', $filterTop)->orderBy('id', 'desc')->get();
        }elseif ($filterTop == __('general.Inactive')) {
            $items  = Item::where('status', $filterTop)->orderBy('id', 'asc')->get();
        }elseif ($filterTop == __('general.Warning')) {
            $items  = Item::where('status', __('general.Active'))->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->get();
        }elseif ($filterTop == __('general.Alert')) {
            $items  = Item::where('status', __('general.Active'))->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->get();
        }else{}
        
        $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
        $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('item_per_unit - stock_alert = 0')->orWhereRaw('item_per_unit - stock_alert = 1');})->orderBy('id', 'asc')->count();
        $items_Alert  = Item::where('status', 'Active')->whereColumn('item_per_unit', '<', 'stock_alert')->orderBy('id', 'asc')->count();
        // $items_Alert  = Item::where('status', 'Active')->whereRaw('item_per_unit < stock_alert')->orderBy('id', 'asc')->count(); //works too

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        //dd($items_Warning);

        return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $unitmeasures = UnitMeasure::orderBy('id', 'desc')->get();
        $groups = Group::orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();

        return view('item.create', compact('companies', 'units', 'unitmeasures', 'groups', 'itemlocations'));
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
        $request->unit_measure_id = Request::get('unit_measure_id');
        $request->item_lenght = Request::get('item_lenght'); 
        $request->item_height = Request::get('item_height'); 
        $request->item_width = Request::get('item_width'); 
        $request->item_weight = Request::get('item_weight'); 
        $request->item_per_unit = Request::get('item_per_unit');
        $request->item_reservation = Request::get('item_reservation'); 
        $request->item_requirement = Request::get('item_requirement');
        $request->stock_alert = Request::get('stock_alert');
        $request->item_note = Request::get('item_note');        
        $request->status = Request::get('status');        
        $request->created_by = Auth::user()->id;

        //$barcode1d = DNS1D::getBarcodeHTML("$request->item_serial", "C128");
        //$barcode2d = DNS2D::getBarcodeHTML("$request->item_serial", "QRCODE");

        //dd($barcode1d);

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemProducerStore(Request $request)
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

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemUnitStore(Request $request)
    {
        //
        $unitname = Request::get('unitname');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        Unit::orderBy('id', 'desc')->insert(['unitname' => $unitname, 'status' => $status, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemUnitMeasureStore(Request $request)
    {
        //
        $unitmeasurename = Request::get('unitmeasurename');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        UnitMeasure::orderBy('id', 'desc')->insert(['unitmeasurename' => $unitmeasurename, 'status' => $status, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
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

    /**
     * Store a newly created resource in storage.
     */
    public function itemLocationStore(Request $request)
    {
        //
        $request = new ItemLocation;

        $request->itemlocation_name = Request::get('itemlocation_name');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $item = Item::findOrFail($id);
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $unitmeasures = UnitMeasure::orderBy('id', 'desc')->get();
        $groups = Group::orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();

        return view('item.show', compact('item', 'companies', 'units', 'unitmeasures', 'groups', 'itemlocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $item = Item::findOrFail($id);
        $companies = Company::orderBy('id', 'desc')->get();
        $units = Unit::orderBy('id', 'desc')->get();
        $unitmeasures = UnitMeasure::orderBy('id', 'desc')->get();
        $groups = Group::orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::orderBy('id', 'desc')->get();

        return view('item.edit', compact('item', 'companies', 'units', 'unitmeasures', 'groups', 'itemlocations'));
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
        $request->unit_measure_id = Request::get('unit_measure_id');
        $request->item_lenght = Request::get('item_lenght'); 
        $request->item_height = Request::get('item_height'); 
        $request->item_width = Request::get('item_width'); 
        $request->item_weight = Request::get('item_weight'); 
        $request->item_per_unit = Request::get('item_per_unit');
        $request->item_reservation = Request::get('item_reservation'); 
        $request->item_requirement = Request::get('item_requirement');
        $request->stock_alert = Request::get('stock_alert');
        $request->item_note = Request::get('item_note');        
        $request->status = Request::get('status');          
        $request->updated_by = Auth::user()->id;

        //dd($request->warranty_expires);

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Updated'));
    }

    public function copyItem($id)
    {
        // Find the item
        $item = Item::findOrFail($id);
        //dd($item->item_name);

        // Create a duplicate
        //$newItem = $items->replicate();
        //$newItem->save();

        // Create a duplicate
        $maxid = Item::orderBy('id', 'desc')->max('id');
        $item_name = $item->item_name . '_copied' . $maxid;
        $item_code = $item->item_code . '_copied' . $maxid;
        $item_serial = $item->item_serial . '_copied' . $maxid;
        $created_by = auth()->id();

        Item::create([
            'item_name' => $item_name,
            'item_code' => $item_code,
            'item_serial' => $item_serial,
            'item_description' => $item->item_description,
            'item_producer' => $item->item_producer,
            'price' => $item->price,
            'unit_id' => $item->unit_id,
            'group_id' => $item->group_id,
            'location_id' => $item->location_id,
            'warranty' => $item->warranty,
            'warranty_lifetime' => $item->warranty_lifetime,
            'warranty_expires' => $item->warranty_expires,
            'warranty_details' => $item->warranty_details,
            'item_sold_to' => $item->item_sold_to,
            'item_sold_date' => $item->item_sold_date,
            'item_sold_price' => $item->item_sold_price,
            'unit_measure_id' => $item->unit_measure_id,
            'item_lenght' => $item->item_lenght,
            'item_height' => $item->item_height,
            'item_width' => $item->item_width,
            'item_weight' => $item->item_weight,
            'item_per_unit' => $item->item_per_unit,
            'item_reservation' => $item->item_reservation,
            'item_requirement' => $item->item_requirement,
            'stock_alert' => $item->stock_alert,
            'item_note' => $item->item_note,
            'status' => $item->status,
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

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
            /*'barcode1d' => DNS1D::getBarcodeHTML($item->item_serial, 'C128'),
            'barcode2d' => DNS2D::getBarcodeHTML($item->item_serial, 'QRCODE'),*/
            'barcode1d' => '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG($item->item_serial, 'C128') . '" />',
            'barcode2d' => '<img src="data:image/png;base64,' . DNS2D::getBarcodePNG($item->item_serial, 'QRCODE') . '" />',
        ]);
    }

    public function importItems(Request $request)
    {
        Request::validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ItemsImport, Request::file('file'));

        return back()->with('success', __('general.Items_Imported_Successfully'));
    }

    public function downloadTemplate()
    {
        return Excel::download(new ItemsTemplateExport, 'items_template.xlsx');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $item = Item::findOrFail($id);

        $item->delete();

        return redirect()->route('item.index')->with('success', __('Deleted Successfully'));
    }
}