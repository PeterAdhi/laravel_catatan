<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Perjalanan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPerjalananController extends Controller
{
    /**
     * Menampilkan daftar semua catatan perjalanan dari semua user.
     */
    public function index()
{
    $perjalanan = Perjalanan::with('user')->latest()->paginate(10);
    $users = User::all();
    return view('admin.perjalanan.index', compact('perjalanan', 'users'));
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
            'jam' => 'required',
            'lokasi' => 'required|string|max:255',
            'suhu' => 'required|numeric',
        ]);

        $perjalanan->update([
            'tanggal' => $request->tanggal,
            'jam'     => $request->jam,
            'lokasi'  => $request->lokasi,
            'suhu'    => $request->suhu,
        ]);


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

    public function exportPdf()
    {
        $perjalanan = Perjalanan::with('user')->latest()->get();

        $pdf = Pdf::loadView('admin.perjalanan.export', compact('perjalanan'))
                  ->setPaper('a4', 'portrait'); // bisa 'landscape'

        return $pdf->download('catatan_perjalanan.pdf');
    }
}
