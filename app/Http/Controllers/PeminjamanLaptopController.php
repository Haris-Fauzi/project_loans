<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanLaptop;
use Illuminate\Http\Request;
use App\Models\Laptop;
use Illuminate\Support\Facades\Auth;

class PeminjamanLaptopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        
        $laptops = Laptop::where('status', 'tersedia')->get();
        return view('siswa.peminjaman.create', compact('laptops'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        PeminjamanLaptop::create([
            'user_id' => Auth::user()->id,
            'laptop_id' => $request->laptop_id,
            'tanggal_pinjam' => now(),
            'status' => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil');
    }

    /**
     * Display the specified resource.
     */
    public function show(PeminjamanLaptop $peminjamanLaptop)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PeminjamanLaptop $peminjamanLaptop)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeminjamanLaptop $peminjamanLaptop)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeminjamanLaptop $peminjamanLaptop)
    {
        //
    }
}
