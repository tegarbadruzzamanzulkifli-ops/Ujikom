<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexAdmin()
    {
        $user = Auth::user();
        $penggunas = User::where("role", "admin")->latest()->paginate(5);
        return view("user.index_admin", compact("penggunas", "user"));
    }

    public function indexStaff()
    {
        $user = Auth::user();
        $penggunas = User::where("role", "staff")->latest()->paginate(5);
        return view("user.index_staff", compact("penggunas", "user"));
    }

    public function create()
    {
        return view("user.create");
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,staff',
        ]);

        $validatedData['password'] = Hash::make(substr($validatedData['email'], 0, 4));
        User::create($validatedData);

        return redirect()->route('user.admin.index')->with('success', 'User created successfully.');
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
        $pengguna = User::findOrFail($id);
        return view("user.editAdmin", compact("pengguna"));
    }

    public function editStaff(string $id)
    {
        $user_staff = User::findOrFail($id);
        $user = Auth::user();
        return view("user.editStaff", compact("user_staff", "user"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = User::findOrFail($id);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|',
            'password' => 'nullable|string|min:6',
        ]);
    
        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $pengguna->update($validatedData);
        return redirect()->back()->with('success', 'User updated successfully.');
    }

        public function updateStaff(Request $request, string $id)
    {
        $pengguna = User::findOrFail($id);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $pengguna->update($validatedData);
        return redirect()->route('dashboard.staff')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengguna = User::findOrFail($id);
        $pengguna->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function resetPassword(string $id)
    {
        $pengguna = User::findOrFail($id);
        $pengguna->password = Hash::make(substr($pengguna->email, 0, 4));
        $pengguna->save();
        return redirect()->back()->with('success', 'Password reset successfully.');
    }

    public function userExport()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
