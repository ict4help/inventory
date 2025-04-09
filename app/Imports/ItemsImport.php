<?php

namespace App\Imports;

//use App\Models\Item;
//use Maatwebsite\Excel\Concerns\ToModel;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Auth;

//class ItemsImport implements ToModel
class ItemsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    /*public function model(array $row)
    {
        return new Item([
            //
        ]);
    }*/

    public function model(array $row)
    {
        return new Item([
            'item_name' => $row['item_name'],
            'item_code' => $row['item_code'],
            'item_serial' => $row['item_serial'],
            'item_description' => $row['item_description'],
            'item_producer' => $row['item_producer'],
            'price' => $row['price'],
            'unit_id' => $row['unit_id'],
            'group_id' => $row['group_id'],
            'location_id' => $row['location_id'],
            'warranty' => $row['warranty'],
            'warranty_lifetime' => $row['warranty_lifetime'],
            'warranty_expires' => $row['warranty_expires'],
            'warranty_details' => $row['warranty_details'],
            'item_sold_to' => $row['item_sold_to'],
            'item_sold_date' => $row['item_sold_date'],
            'item_sold_price' => $row['item_sold_price'],
            'item_note' => $row['item_note'],
            'status' => 'Active',
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);
    }
}
