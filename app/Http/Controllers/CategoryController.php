<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Item_category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $categories = Item_category::latest()->paginate(5);
        return view("category.index", compact("categories", "user"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("category.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division' => 'required|string|max:255',
        ]);

        Item_category::create($validated);

        return redirect()->route('category.index')->with('success','Data kategori berhasil ditambahkan!');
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
        $item = Item_category::findOrFail($id);
        return view('category.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division' => 'required|string|max:255',
        ]);

        $category = Item_category::findOrFail($id);
        $category->update($validated);

        return redirect()->route('category.index')->with('success','Data kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Item_category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index')->with('success','Data kategori berhasil dihapus!');
    }
}
