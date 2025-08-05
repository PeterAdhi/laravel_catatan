<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perjalanan;
use Illuminate\Http\Request;

class AdminPerjalananController extends Controller
{
    /**
     * Menampilkan daftar semua catatan perjalanan dari semua user.
     */
    public function index()
    {
        $perjalanan = Perjalanan::with('user')->latest()->get();
        return view('admin.perjalanan.index', compact('perjalanan'));
    }
    
    /**
     * Menampilkan form untuk mengedit catatan perjalanan tertentu (oleh admin).
     */
    public function edit(Perjalanan $perjalanan)
    {
        return view('admin.perjalanan.edit', compact('perjalanan'));
    }

    /**
     * Memperbarui catatan perjalanan tertentu di database (oleh admin).
     */
    public function update(Request $request, Perjalanan $perjalanan)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'lokasi' => 'required|string|max:255',
        ]);

        $perjalanan->update($request->all());

        return redirect()->route('admin.perjalanan.index')->with('success', 'Catatan perjalanan berhasil diperbarui!');
    }

    /**
     * Menghapus catatan perjalanan tertentu dari database (oleh admin).
     */
    public function destroy(Perjalanan $perjalanan)
    {
        $perjalanan->delete();

        return redirect()->route('admin.perjalanan.index')->with('success', 'Catatan perjalanan berhasil dihapus!');
    }
}