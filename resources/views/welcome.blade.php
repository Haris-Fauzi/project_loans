@extends('layouts.app')

@section('content')
<div class="hero-wrapper text-white d-flex align-items-center">

    <div class="container">
        <div class="row align-items-center min-vh-100">

            {{-- KIRI : TEKS HERO --}}
            <div class="col-md-6 mb-5 mb-md-0">
                <h1 class="display-4 fw-bold mb-4">
                    Sistem Peminjaman Laptop
                </h1>

                <p class="lead mb-4">
                    Kelola peminjaman laptop laboratorium secara digital,
                    cepat, dan tertata rapi untuk siswa dan admin.
                </p>

                @guest
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                            Register
                        </a>
                    </div>
                @endguest

                @auth
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-success btn-lg px-4">
                        Masuk Dashboard
                    </a>
                @endauth
            </div>

            {{-- KANAN : GLASS CARD --}}
            <div class="col-md-6">
                <div class="glass p-5">
                    <h4 class="fw-bold mb-3">Fitur Utama</h4>
                    <ul class="list-unstyled text-light">
                        <li class="mb-2">✔️ Pengajuan peminjaman online</li>
                        <li class="mb-2">✔️ Persetujuan admin lab</li>
                        <li class="mb-2">✔️ Monitoring status laptop</li>
                        <li class="mb-2">✔️ Riwayat peminjaman siswa</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
