<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($user->role === 'staff') {
            return redirect()->route('dashboard.staff');
        }

        return redirect()->route('landingpage');
    }

    public function admin()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('dashboard.admin', compact('user'));
        }

        return redirect()->route('landingpage');
    }

    public function staff()
    {
        $user = Auth::user();

        if ($user->role === 'staff') {
            return view('dashboard.staff', compact('user'));
        }

        return redirect()->route('landingpage');
    }
}
