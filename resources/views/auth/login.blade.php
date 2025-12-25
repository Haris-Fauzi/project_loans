@extends('layouts.app')

@section('content')
<div class="container-fluid min-vh-100">
    <div class="row min-vh-100">

        {{-- KIRI : GAMBAR --}}
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center hero-wrapper text-white">
            <div class="text-center px-5">
                <h1 class="fw-bold display-5 mb-3">LAB LAPTOP</h1>
                <p class="lead fs-4">
                    Sistem peminjaman laptop laboratorium
                    yang cepat, rapi, dan terkontrol.
                </p>
            </div>
        </div>

        {{-- KANAN : FORM --}}
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="glass p-5 text-white"
                 style="width:100%; max-width:520px;">

                <h2 class="fw-bold mb-4 text-center">Login</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="form-label fs-5">Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control form-control-lg
                               @error('email') is-invalid @enderror"
                               required autofocus>

                        @error('email')
                            <div class="invalid-feedback fs-6">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label class="form-label fs-5">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control form-control-lg
                               @error('password') is-invalid @enderror"
                               required>

                        @error('password')
                            <div class="invalid-feedback fs-6">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div class="mb-4 form-check fs-6">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remember"
                               id="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    {{-- Login Button --}}
                    <div class="d-grid mb-3">
                        <button type="submit"
                                class="btn btn-primary btn-lg py-3">
                            Login
                        </button>
                    </div>

                    {{-- Divider --}}
                    <div class="text-center text-light my-3">
                        <small>Belum punya akun?
                            <a href="{{ route('register') }}" class="text-light">
                                Register
                            </a>
                        </small>
                        
                    </div>


                    {{-- Forgot --}}
                    @if (Route::has('password.request'))
                        <div class="text-center">
                            <a class="text-light fs-6"
                               href="{{ route('password.request') }}">
                                Lupa password?
                            </a>
                        </div>
                    @endif

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
