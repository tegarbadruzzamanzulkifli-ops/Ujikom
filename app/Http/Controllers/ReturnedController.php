<?php

namespace App\Http\Controllers;

use App\Models\Borrowed_item;
use App\Models\Returned_item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $returnedItems = Returned_item::with('borrowed_item.item_stock', 'user')->latest()->paginate(5);
        return view('returned.index', compact('user', 'returnedItems'));
    }

    public function return(Request $request, $id)
    {
        $user = Auth::user();
        $borrowedItem = Borrowed_item::findOrFail($id);

        $alreadyReturned = Returned_item::where('borrowed_item_id', $borrowedItem->id)->exists();
        if ($alreadyReturned) {
            return redirect()->route('lending.staff.index')->with('error', 'Item ini sudah direturn sebelumnya.');
        }

        Returned_item::create([
            'staff_id' => $user->id,
            'borrowed_item_id' => $borrowedItem->id,
            'return_date' => now(),
            'notes' => 'Returned by ' . $user->name,
        ]);

        return redirect()->route('returned.staff.index')->with('success', 'Item returned successfully!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
