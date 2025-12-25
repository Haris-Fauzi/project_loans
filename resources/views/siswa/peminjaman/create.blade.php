@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-center align-items-center"
     style="min-height: calc(100vh - 120px);">

    <div style="width:100%; max-width:520px">

        <h3 class="text-white fw-bold mb-4 text-center">
            Ajukan Peminjaman Laptop
        </h3>

        <div class="glass p-4 text-white">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="alert alert-success py-2">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/siswa/pinjam" method="POST">
                @csrf

                {{-- PILIH LAPTOP --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Pilih Laptop
                    </label>

                    <select name="laptop_id"
                            class="form-select"
                            required>
                        <option value="">-- Pilih Laptop --</option>

                        @foreach($laptops as $laptop)
                            <option value="{{ $laptop->id }}">
                                {{ $laptop->kode_laptop }}
                                — {{ $laptop->merk }} {{ $laptop->tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SUBMIT --}}
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary">
                        Ajukan Peminjaman
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection
