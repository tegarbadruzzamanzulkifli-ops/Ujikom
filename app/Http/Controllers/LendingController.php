<?php

namespace App\Http\Controllers;

use App\Exports\LendingExport;
use App\Models\Borrowed_item;
use App\Models\Item_stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LendingController extends Controller
{
    public function export()
    {
        return Excel::download(new LendingExport, 'borrowed-and-returned-items.xlsx');
    }

    public function index()
    {
        $user = Auth::user();
        $lendings = Borrowed_item::with('item_stock', 'user')
            ->whereDoesntHave('returned_items')
            ->latest()
            ->paginate(10);

        $itemIds = collect($lendings->items())->pluck('item_id')->filter()->unique()->values();

        $borrowedTotals = Borrowed_item::selectRaw('item_id, SUM(total_item) as total_borrowed')
            ->whereDoesntHave('returned_items')
            ->whereIn('item_id', $itemIds)
            ->groupBy('item_id')
            ->pluck('total_borrowed', 'item_id');

        $itemsById = Item_stock::whereIn('id', $itemIds)->get()->keyBy('id');

        $availableStockByItemId = [];
        foreach ($itemIds as $itemId) {
            $item = $itemsById->get($itemId);

            if (!$item) {
                $availableStockByItemId[$itemId] = 0;
                continue;
            }

            $availableStockByItemId[$itemId] = max(
                0,
                (int) $item->total_stock - (int) ($borrowedTotals[$itemId] ?? 0) - (int) ($item->total_repaired ?? 0)
            );
        }

        return view('lending.index', compact('user', 'lendings', 'availableStockByItemId'));
    }

    public function create()
    {
        $items = Item_stock::all();
        return view('lending.create', compact('items'));
    } 
        public function store(Request $request)
    {
        $validated = $request->validate([
            'name_of_borrower' => ['required', 'string', 'max:255'],
            'notes' => ['required', 'max:255'],
            'item_id' => ['required', 'array'],
            'item_id.*' => ['required'],
            'total_item' => ['required', 'array'],
            'total_item.*' => ['required', 'integer', 'min:1'],
        ]);

        foreach ($request->item_id as $index => $itemId) {
            $item = Item_stock::findOrFail($itemId);

            $requestedTotal = $request->total_item[$index];
            $availableStock = $item->total_stock - Borrowed_item::where('item_id', $itemId)->sum('total_item') - $item->total_repaired;

            if ($requestedTotal > $availableStock) {
                return back()
                    ->withInput()
                    ->withErrors(['stok_error' => 'Gagal! Stok ' . $item->item_name . ' tidak cukup. (Sisa stok: ' . $availableStock . ')']);
            }
        }

        $edited_by = Auth::user()->id;
        
        $date = now();

        foreach ($request->item_id as $index => $itemId) {
            Borrowed_item::create([
                'name_of_borrower' => $request->name_of_borrower,
                'notes' => $request->notes,
                'item_id' => $itemId,
                'total_item' => $request->total_item[$index],
                'staff_id' => $edited_by,
                'date' => $date
            ]);

        }

        return redirect()->route('lending.staff.index')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

}
