<?php
namespace App\Http\Controllers;

use App\Models\Perjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Ambil data total perjalanan dan 5 catatan terakhir
        $totalPerjalanan = Auth::user()->perjalanan()->count();
        $perjalananTerakhir = Auth::user()->perjalanan()->latest()->take(5)->get();

        return view('dashboard', [
            'totalPerjalanan' => $totalPerjalanan,
            'perjalananTerakhir' => $perjalananTerakhir,
        ]);
    }
}