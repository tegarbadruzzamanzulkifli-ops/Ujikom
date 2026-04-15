<?php

namespace App\Exports;

use App\Models\Item_stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Item_stock::all();
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->name,
            $item->category->name,
            $item->repair,
            $item->quantity,
            $item->created_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Category',
            'Quantity',
            'Created At',
        ];
    }
}
