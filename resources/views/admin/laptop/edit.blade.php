@extends('layouts.app')

@section('content')

<h3 class="text-white fw-bold mb-4">
    Edit Laptop
</h3>

<div class="glass p-4 text-white">

    <form method="POST" action="{{ route('admin.laptop.update', $laptop->id) }}">
        @csrf
        @method('PUT')

        {{-- KODE LAPTOP --}}
        <div class="mb-3">
            <label class="form-label text-light">Kode Laptop</label>
            <input type="text"
                   name="kode_laptop"
                   class="form-control"
                   value="{{ $laptop->kode_laptop }}"
                   required>
        </div>

        {{-- MERK --}}
        <div class="mb-3">
            <label class="form-label text-light">Merk</label>
            <input type="text"
                   name="merk"
                   class="form-control"
                   value="{{ $laptop->merk }}"
                   required>
        </div>

        {{-- TIPE --}}
        <div class="mb-3">
            <label class="form-label text-light">Tipe</label>
            <input type="text"
                   name="tipe"
                   class="form-control"
                   value="{{ $laptop->tipe }}"
                   required>
        </div>

        {{-- STATUS --}}
        <div class="mb-3">
            <label class="form-label text-light">Status Laptop</label>
            <select name="status" class="form-select" required>
                <option value="tersedia"
                    {{ $laptop->status == 'tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>
                <option value="dipinjam"
                    {{ $laptop->status == 'dipinjam' ? 'selected' : '' }}>
                    Dipinjam
                </option>
            </select>
        </div>

        {{-- SPESIFIKASI --}}
        <div class="mb-4">
            <label class="form-label text-light">Spesifikasi</label>
            <textarea name="spesifikasi"
                      class="form-control"
                      rows="3"
                      required>{{ $laptop->spesifikasi }}</textarea>
        </div>

        {{-- KONDISI --}}
        <div class="mb-3">
            <label class="form-label text-light">Kondisi</label>
            <input type="text"
                   name="kondisi"
                   class="form-control"
                   value="{{ $laptop->kondisi }}"
                   required>
        </div>

        {{-- ACTION --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.laptop.index') }}"
               class="btn btn-outline-light btn-sm">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-warning btn-sm">
                Update Laptop
            </button>
        </div>

    </form>

</div>

@endsection
