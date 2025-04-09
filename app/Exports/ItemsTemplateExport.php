<?php

namespace App\Exports;

//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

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
                'Dell',
                1499.99,
                '1',
                '1',
                '1',
                'on',
                'on',
                '2028-04-01',
                'Covers parts & labor',
                '1',
                '2025-03-01',
                '125.55',
                'Assigned to sales team',
                null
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
            'group_id',
            'location_id',
            'warranty',
            'warranty_lifetime',
            'warranty_expires',
            'warranty_details',
            'item_sold_to',
            'item_sold_date',
            'item_sold_price',
            'item_note',
        ];
    }
}
