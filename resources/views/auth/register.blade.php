@extends('layouts.app')

@section('content')
<div class="container-fluid min-vh-100 overflow-hidden">
    <div class="row min-vh-100">

        {{-- KIRI : FORM REGISTER --}}
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="glass p-4 p-md-5 text-white"
                 style="width:100%; max-width:480px;">

                <h3 class="fw-bold mb-4 text-center">
                    Register
                </h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control
                               @error('name') is-invalid @enderror"
                               required autofocus>
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control
                               @error('email') is-invalid @enderror"
                               required>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control
                               @error('password') is-invalid @enderror"
                               required>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               required>
                    </div>

                    {{-- Button --}}
                    <div class="d-grid mb-3">
                        <button type="submit"
                                class="btn btn-primary py-2">
                            Register
                        </button>
                    </div>

                    {{-- Login link --}}
                    <div class="text-center">
                        <small>
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-light">
                                Login
                            </a>
                        </small>
                    </div>

                </form>

            </div>
        </div>

        {{-- KANAN : GAMBAR --}}
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center hero-wrapper text-white">
            <div class="text-center px-5">
                <h1 class="fw-bold display-6 mb-3">
                    LAB LAPTOP
                </h1>
                <p class="lead">
                    Akses sistem peminjaman
                    laptop laboratorium sekolah.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

