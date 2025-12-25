@extends('layouts.app')

@section('content')

<h3 class="text-white fw-bold mb-4">
    Tambah Laptop
</h3>

<div class="glass p-4 text-white">

    <form method="POST" action="{{ route('admin.laptop.store') }}">
        @csrf

        {{-- KODE LAPTOP --}}
        <div class="mb-3">
            <label class="form-label text-light">Kode Laptop</label>
            <input type="text"
                   name="kode_laptop"
                   class="form-control"
                   placeholder="Contoh: LP-001"
                   required>
        </div>

        {{-- MERK --}}
        <div class="mb-3">
            <label class="form-label text-light">Merk</label>
            <input type="text"
                   name="merk"
                   class="form-control"
                   placeholder="Contoh: ASUS"
                   required>
        </div>

        {{-- TIPE --}}
        <div class="mb-3">
            <label class="form-label text-light">Tipe</label>
            <input type="text"
                   name="tipe"
                   class="form-control"
                   placeholder="Contoh: Vivobook 14"
                   required>
        </div>

        {{-- SPESIFIKASI --}}
        <div class="mb-4">
            <label class="form-label text-light">Spesifikasi</label>
            <textarea name="spesifikasi"
                      class="form-control"
                      rows="3"
                      placeholder="RAM, Storage, Processor, dll"
                      required></textarea>
        </div>

        {{-- KONDISI --}}
        <div class="mb-3">
            <label class="form-label text-light">kondisi</label>
            <input type="text"
                   name="kondisi"
                   class="form-control"
                   placeholder="baik, rusak, dll"
                   required>
        </div>

        {{-- ACTION --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.laptop.index') }}"
               class="btn btn-outline-light btn-sm">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-primary btn-sm">
                Simpan Laptop
            </button>
        </div>

    </form>

</div>

@endsection
