<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanLaptop;

class PeminjamanController extends Controller
{
    //
    public function index()
    {
        $data = PeminjamanLaptop::with('user', 'laptop')->get();
        return view('admin.peminjaman.index', compact('data'));
    }
    
    public function approve($id)
    {
        $peminjaman = PeminjamanLaptop::findOrFail($id);
        $peminjaman->update(['status' => 'disetujui']);
    
        $peminjaman->laptop->update(['status' => 'dipinjam']);
    
        return back();
    }
    
    public function reject($id)
    {
        PeminjamanLaptop::findOrFail($id)
            ->update(['status' => 'ditolak']);
    
        return back();
    }

    public function kembali($id)
    {
        $peminjaman = PeminjamanLaptop::findOrFail($id);

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        $peminjaman->laptop->update([
            'status' => 'tersedia',
        ]);

        return back()->with('success', 'Laptop berhasil dikembalikan');
    }

    
}
