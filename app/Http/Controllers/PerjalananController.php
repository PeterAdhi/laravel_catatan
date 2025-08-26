<?php
namespace App\Http\Controllers;

use App\Models\Perjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerjalananController extends Controller
{
    public function index()
    {
        $perjalanan = Auth::user()->perjalanan()->latest()->paginate(6);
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
        // Hanya admin yang boleh edit
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengedit catatan ini.');
        }

        return view('perjalanan.edit', compact('perjalanan'));
    }

    public function update(Request $request, Perjalanan $perjalanan)
    {
        // Hanya admin yang boleh update
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui catatan ini.');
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
        // Hanya admin yang boleh hapus
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk menghapus catatan ini.');
        }

        $perjalanan->delete();
        return redirect()->route('perjalanan.index')->with('success', 'Catatan perjalanan berhasil dihapus.');
    }
}
