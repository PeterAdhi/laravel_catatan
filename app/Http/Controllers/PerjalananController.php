<?php
namespace App\Http\Controllers;

use App\Models\Perjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerjalananController extends Controller
{
    public function index()
    {
        $perjalanan = Auth::user()->perjalanan()->latest()->get();
        return view('perjalanan.index', compact('perjalanan'));
    }

    public function create()
    {
        return view('perjalanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required',
            'lokasi' => 'required|string|max:255',
            'suhu' => 'required|numeric',
        ]);

        Auth::user()->perjalanan()->create($validated);

        return redirect()->route('perjalanan.index')->with('success', 'Catatan perjalanan berhasil ditambahkan.');
    }

    public function edit(Perjalanan $perjalanan)
    {
        // Pastikan hanya pemilik yang bisa mengedit
        if (Auth::id() !== $perjalanan->user_id) {
            abort(403);
        }
        return view('perjalanan.edit', compact('perjalanan'));
    }

    public function update(Request $request, Perjalanan $perjalanan)
    {
        if (Auth::id() !== $perjalanan->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required',
            'lokasi' => 'required|string|max:255',
            'suhu' => 'required|numeric',
        ]);

        $perjalanan->update($validated);

        return redirect()->route('perjalanan.index')->with('success', 'Catatan perjalanan berhasil diperbarui.');
    }

    public function destroy(Perjalanan $perjalanan)
    {
        if (Auth::id() !== $perjalanan->user_id) {
            abort(403);
        }
        
        $perjalanan->delete();
        return redirect()->route('perjalanan.index')->with('success', 'Catatan perjalanan berhasil dihapus.');
    }
}