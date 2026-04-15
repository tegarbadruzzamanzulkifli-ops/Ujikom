<?php

namespace App\Exports;

use App\Models\Borrowed_item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LendingExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Borrowed_item::with(['item_stock', 'user', 'returned_items.user'])
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Borrowed ID',
            'Item Name',
            'Borrower Name',
            'Borrowed Qty',
            'Borrowed Date',
            'Borrowed By Staff',
            'Status',
            'Return Date',
            'Returned By Staff',
            'Return Notes',
        ];
    }

    public function map($borrowed): array
    {
        $returned = $borrowed->returned_items->sortByDesc('return_date')->first();

        return [
            $borrowed->id,
            optional($borrowed->item_stock)->item_name ?? '-',
            $borrowed->name_of_borrower,
            $borrowed->total_item,
            optional($borrowed->date)->format('Y-m-d') ?? '-',
            optional($borrowed->user)->name ?? '-',
            $returned ? 'Returned' : 'Active',
            optional($returned?->return_date)->format('Y-m-d') ?? '-',
            optional($returned?->user)->name ?? '-',
            $returned?->notes ?? '-',
        ];
    }
}