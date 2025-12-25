@extends('layouts.app')

@section('content')
<h3 class="text-white mb-4">Dashboard Admin</h3>

<div class="row g-4">
    <div class="col-md-3">
        <div class="glass p-4 text-white">
            <small>Total Laptop</small>
            <h2>{{ $totalLaptop }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass p-4 text-white">
            <small>Tersedia</small>
            <h2>{{ $laptopTersedia }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass p-4 text-white">
            <small>Dipinjam</small>
            <h2>{{ $laptopDipinjam }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass p-4 text-white">
            <small>Peminjaman Aktif</small>
            <h2>{{ $peminjamanAktif }}</h2>
        </div>
    </div>
</div>
@endsection
