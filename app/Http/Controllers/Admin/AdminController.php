<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // Import model User
use App\Models\Perjalanan; // Import model Perjalanan

class AdminController extends Controller
{
    public function index()
    {
        // Logika untuk admin dashboard
        $totalUsers = User::count();
        $totalPerjalanan = Perjalanan::count();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalPerjalanan' => $totalPerjalanan,
        ]);
    }
}