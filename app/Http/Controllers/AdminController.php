<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laptop;
use App\Models\PeminjamanLaptop;

class AdminController extends Controller
{
 public function index()
 {
    $totalLaptop = Laptop::count();
    $laptopTersedia = Laptop::where('status', 'tersedia')->count();
    $laptopDipinjam = Laptop::where('status', 'dipinjam')->count();
    $totalPeminjaman = PeminjamanLaptop::count();
    $peminjamanAktif = PeminjamanLaptop::where('status', 'disetujui')->count();

    return view('admin.dashboard', compact(
        'totalLaptop',
        'laptopTersedia',
        'laptopDipinjam',
        'totalPeminjaman',
        'peminjamanAktif'
    ));
 }
}
