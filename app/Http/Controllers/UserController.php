<?php  

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
 public function index()
 {
    $peminjaman = Auth::user()->peminjaman ?? collect(); // relasi user->peminjaman
    return view('siswa.dashboard', compact('peminjaman'));
    
 }
}