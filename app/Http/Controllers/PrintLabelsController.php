<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Request;
use Barryvdh\DomPDF\Facade\Pdf;
//use Barryvdh\Snappy\Facades\SnappyPdf;
//use Spatie\LaravelPdf\Facades\Pdf;
use App\Models\PrintLabel;
use App\Models\Item;
use App\Models\Label;
use App\Models\ItemData;
use Validator;
use DB;
use Auth;

class PrintLabelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $printlabels = PrintLabel::orderBy('id', 'desc')->get();
        $items = Item::orderBy('id', 'desc')->get();
        $labels = Label::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');
        //dd($printlabels);

        return view('printlabel.index', compact('printlabels', 'items', 'labels', 'iconview', 'iconedit', 'icondelete'));
    }

    public function getItems()
    {
        return response()->json(Item::all()); // Fetch all items
    }

    public function getLabels()
    {
        return response()->json(Label::all()); // Fetch all label sizes
    }

    // PrintLabelController.php
    public function getLabelConfig($labelId)
    {
        $label = PrintLabel::with('fields')->find($labelId);

        return response()->json($label);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $items = Item::orderBy('id', 'desc')->get();
        $labels = Label::orderBy('id', 'desc')->get();

        return view('printlabel.create', compact('items', 'labels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function saveLabelConfig(Request $request)
    {
        $itemId = $request->input('item_id');
        $labelId = $request->input('label_id');
        $fields = $request->input('fields');
        $barcode1d = $request->input('barcode1d');
        $barcode2d = $request->input('barcode2d');
        $userId = auth()->id();
        $plidmaxid = PrintLabel::orderBy('id', 'desc')->max('id');

        //dd($plidmaxid);

        if ($plidmaxid) {
            $plid = ++$plidmaxid;
        }else{ 
            DB::statement("ALTER TABLE print_labels AUTO_INCREMENT = 1"); // If no records we resets the auto-increment to 1
            $plid = '1';
        }

        //dd($plid);      

        if (!$itemId || !$labelId || (empty($fields) && !$barcode1d && !$barcode2d)) {
            return response()->json(['error' => 'Missing label or fields data'], 400);
        }

        try {
            PrintLabel::insert([
                'item_id' => $itemId,
                'label_id' => $labelId,
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($fields as $field) {
                ItemData::insert([
                    'pl_id' => $plid,
                    'itemdata' => $field['itemdata'],
                    'left' => $field['left'],
                    'top' => $field['top'],
                    'width' => $field['width'],
                    'height' => $field['height'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Save the barcode1d if it exists
            if ($barcode1d) {
                ItemData::insert([
                    'pl_id' => $plid,
                    //'itemdata' => $barcode1d ? json_encode($barcode1d) : null, // Save the barcode1d HTML inside itemdata // This works too
                    'itemdata' => json_encode($barcode1d),  // Save the barcode1d HTML as JSON string
                    'left' => 0,  // Adjust position for barcode if needed
                    'top' => 0,
                    'width' => 100,  // Adjust the width as per your requirement
                    'height' => 30,  // Adjust the height
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Save the barcode2d if it exists
            if ($barcode2d) {
                ItemData::insert([
                    'pl_id' => $plid,
                    //'itemdata' => $barcode2d ? json_encode($barcode2d) : null, // Save the barcode1d HTML inside itemdata // This works too
                    'itemdata' => json_encode($barcode2d),  // Save the barcode1d HTML as JSON string
                    'left' => 0,  // Adjust position for barcode if needed
                    'top' => 40,  // You can offset this if you want it below the 1D barcode
                    'width' => 100,  // Adjust the width
                    'height' => 100,  // Adjust the height for 2D barcode
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json(['message' => 'Label configuration saved successfully']);
            return redirect('printlabel.index')->with('success', 'Label configuration saved successfully!');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to save label configuration',
                'details' => $e->getMessage()
            ], 500);
        }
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
        $printlabels = PrintLabel::findOrFail($id);
        $items = Item::all(); // Fetch items
        $itemsdata = ItemData::where('pl_id', $id)->get(); // Fetch itemsdata for label preview
        $labelsid = Label::where('id', $printlabels->label_id)->value('id');
        $label = Label::findOrFail($labelsid);
        //dd($label);

        // Get the measurement unit (inches or centimeters)
        $lmeasure = $label->lmeasure; // 'in' or 'cm'

        // Define the DPI (dots per inch) for conversion
        $dpi = 96;  // Default DPI, adjust if necessary

        // Function to convert inches or cm to pixels
        function convertToUnits($pixels, $dpi, $lmeasure) {
            if ($lmeasure === 'in') {
                return $pixels * $dpi;  // Convert to px
            } elseif ($lmeasure === 'cm') {
                return ($pixels * $dpi) / 2.54;  // Convert to px
            }
            return $pixels;  // Default is pixels if no valid unit
        }

        // Convert dimensions from pixels to the desired units (inches or cm)
        $labelWidth = convertToUnits($label->lwidth, $dpi, $lmeasure);
        $labelHeight = convertToUnits($label->lheight, $dpi, $lmeasure);
        //dd($labelWidth);

        return view('printlabel.edit', compact('printlabels', 'items', 'itemsdata', 'labelWidth', 'labelHeight'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $label = PrintLabel::findOrFail($id);
        $itemsdatas = ItemData::where('pl_id', $id)->get();
        //dd($request->fields);

        // Validate the request
        $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'nullable|exists:itemdata,id', // Check if the field exists
            'fields.*.itemdata' => 'required|string',
            'fields.*.left' => 'required|numeric',
            'fields.*.top' => 'required|numeric',
            'fields.*.width' => 'required|numeric',
            'fields.*.height' => 'required|numeric',
        ]);

        foreach ($request->fields as $field) {
            ItemData::where('pl_id', $label->id)->where('itemdata', $field['itemdata'])->update([
                'itemdata' => $field['itemdata'],
                'left' => $field['left'],
                'top' => $field['top'],
                'width' => $field['width'],
                'height' => $field['height'],
                'updated_at' => now(),
            ]);
        }

        // Save the barcode1d if it exists
            if ($itemsdatas->barcode1d) {
                ItemData::where('pl_id', $label->id)->where('itemdata', $field['itemdata'])->update([
                    'itemdata' => $barcode1d,  // Save the barcode1d HTML inside itemdata
                    'left' => 0,  // Adjust position for barcode if needed
                    'top' => 0,
                    'width' => 100,  // Adjust the width as per your requirement
                    'height' => 30,  // Adjust the height
                    'field_name' => 'barcode1d',  // Specify the field name for the barcode
                    'updated_at' => now(),
                ]);
            }

            // Save the barcode2d if it exists
            if ($itemsdatas->barcode2d) {
                ItemData::where('pl_id', $label->id)->where('itemdata', $field['itemdata'])->update([
                    'itemdata' => $barcode2d,  // Save the barcode2d HTML inside itemdata
                    'left' => 0,  // Adjust position for barcode if needed
                    'top' => 40,  // You can offset this if you want it below the 1D barcode
                    'width' => 100,  // Adjust the width
                    'height' => 100,  // Adjust the height for 2D barcode
                    'field_name' => 'barcode2d',  // Specify the field name for the barcode
                    'updated_at' => now(),
                ]);
            }

        return response()->json(['message' => 'Label updated successfully!']);
    }

    public function exportToPDF($id)
    {
        $printLabel = PrintLabel::findOrFail($id);
        $label = Label::findOrFail($printLabel->label_id); // Get label settings
        $fields = ItemData::where('pl_id', $id)->get(); // Get item data

        // Get the measurement unit (inches or centimeters)
        $lmeasure = $label->lmeasure; // 'in' or 'cm'

        // Define the DPI (dots per inch) for conversion
        $dpi = 96;  // Default DPI, adjust if necessary

        // Function to convert inches or cm to pixels
        function convertToUnits($pixels, $dpi, $lmeasure) {
            if ($lmeasure === 'in') {
                return $pixels * $dpi;  // Convert to px
            } elseif ($lmeasure === 'cm') {
                return ($pixels * $dpi) / 2.54;  // Convert to px
            }
            return $pixels;  // Default is pixels if no valid unit
        }

        $lstart = $label->lstart;
        $lend = $label->lend;

        // Convert dimensions from pixels to the desired units (inches or cm)
        $labelWidth = convertToUnits($label->lwidth, $dpi, $lmeasure);
        $labelHeight = convertToUnits($label->lheight, $dpi, $lmeasure);
        $labelSpaceBottom = convertToUnits($label->lsbottom, $dpi, $lmeasure);
        $labelSpaceLeft = convertToUnits($label->lsleft, $dpi, $lmeasure);
        $pageWidth = convertToUnits($label->pwidth, $dpi, $lmeasure);
        $pageHeight = convertToUnits($label->pheight, $dpi, $lmeasure);
        $paddingTop = convertToUnits($label->padtop, $dpi, $lmeasure);
        $paddingBottom = convertToUnits($label->padbottom, $dpi, $lmeasure);
        $paddingLeft = convertToUnits($label->padleft, $dpi, $lmeasure);
        $paddingRight = convertToUnits($label->padright, $dpi, $lmeasure);

        //dd($paddingTop);

        // Pass variables to the view
        $pdf = Pdf::loadView('printlabel.pdf', compact(
            'printLabel', 'fields', 'lstart', 'lend',
            'labelWidth', 'labelHeight', 'labelSpaceBottom', 'labelSpaceLeft', 'pageWidth', 'pageHeight',
            'paddingTop', 'paddingBottom', 'paddingLeft', 'paddingRight'
        ));

        return $pdf->download('Label_' . $id . '.pdf');
        //return $pdf->stream();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $printLabels = PrintLabel::findOrFail($id);
        $itemdatas = ItemData::where('pl_id', $id)->get();

        //dd($itemdatas);

        foreach ($itemdatas as $itemdata) {
            $itemdata = ItemData::findOrFail($itemdata->id);
            $itemdata->delete();
        }

        $printLabels->delete();

        $plidmaxid = PrintLabel::orderBy('id', 'desc')->max('id');
        $nextid = ++$plidmaxid;

        if ($plidmaxid) {
            DB::statement("ALTER TABLE print_labels AUTO_INCREMENT = $nextid"); // If records, we resets the auto-increment to the maxid plus 1
        }else{ 
            DB::statement("ALTER TABLE print_labels AUTO_INCREMENT = 1"); // If no records, we resets the auto-increment to 1
        }
              

        return redirect()->route('printlabel.index')->with('success', __('general.Record_Deleted'));
    }
}
