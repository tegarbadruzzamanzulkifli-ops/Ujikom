<?php

namespace App\Http\Controllers;

use App\Models\Item_category;
use App\Models\Borrowed_item;
use App\Models\Item_stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $items = Item_stock::with('category')
            ->withCount([
                'borrowed_items as total_borrowed' => function ($query) {
                    $query->whereDoesntHave('returned_items');
                }
            ])
            ->latest()
            ->paginate(5);
        return view("item.index", compact("items", "user"));
    }

    public function indexStaff()
    {
        $user = Auth::user();
        $items = Item_stock::with('category')
            ->withCount([
                'borrowed_items as total_borrowed' => function ($query) {
                    $query->whereDoesntHave('returned_items');
                }
            ])
            ->latest()
            ->paginate(5);
        return view("item.index_staff", compact("items", "user"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Item_category::all();
        return view("item.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'item_name' => 'required|string|max:255',
            'category_id' => 'required|exists:item_categories,id',
            'total_stock' => 'required|integer|min:0',
        ]);

        Item_stock::create($validatedData);

        return redirect()->route('item.index')->with('success', 'Item created successfully.');
    }

    public function checkLending($id)
    {   
        $user = Auth::user();
        $item = Item_stock::findOrFail($id);
        $borrowedItems = Borrowed_item::where('item_id', $id)
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('item.checkLending', compact('item', 'borrowedItems', 'user'));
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
        $item = Item_stock::findOrFail($id);
        $categories = Item_category::all();
        return view("item.edit", compact("item", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'item_name' => 'required|string|max:255',
            'category_id' => 'required|exists:item_categories,id',
            'total_stock' => 'required|integer|min:0',
            'total_repaired' => 'nullable|integer|min:0',
        ]);

        $item = Item_stock::findOrFail($id);
        $item->update($validatedData);

        return redirect()->route('item.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item_stock::findOrFail($id);
        $item->delete();

        return redirect()->route('item.index')->with('success', 'Item deleted successfully.');
    }
}
