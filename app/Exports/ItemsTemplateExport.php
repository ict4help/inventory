<?php

namespace App\Exports;

//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Auth;

//class ItemsTemplateExport implements FromCollection
class ItemsTemplateExport implements FromArray, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        //
    }*/

    public function array(): array
    {
        return [
            [
                'Laptop',
                'ITM001',
                'SN123456789',
                'High-end business laptop',
                '1',
                1499.99,
                '1',
                '1',
                '1',
                '1',
                'on',
                'on',
                '2028-04-01',
                'Covers parts & labor',
                '0.00',
                '0.00',
                '0.00',
                '0.00',
                '0.00',
                '0.00',
                '0.00',
                '0.00',
                '',
                'Active',
                auth()->id(),
                auth()->id(),
            ]
        ];
    }

    public function headings(): array
    {
        return [
            'item_name',
            'item_code',
            'item_serial',
            'item_description',
            'item_producer',
            'price',
            'unit_id',
            'unit_measure_id',
            'group_id',
            'location_id',
            'warranty',
            'warranty_lifetime',
            'warranty_expires',
            'warranty_details',
            'item_lenght',
            'item_height',
            'item_width',
            'item_weight',
            'item_per_unit',
            'item_reservation',
            'item_requirement',
            'stock_alert',
            'item_note',
            'status',
            'created_by',
            'updated_by',
        ];
    }
}
