@extends('layouts.app')

@section('content')

<h3 class="text-white fw-bold mb-4">
    Data Laptop
</h3>

<div class="glass p-4 text-white">

    {{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">

    {{-- SEARCH --}}
    <form action="{{ route('admin.laptop.index') }}" method="GET" class="d-flex">
        <input type="text"
               name="search"
               class="form-control form-control-sm me-2"
               placeholder="Cari laptop..."
               value="{{ request('search') }}">
        <button class="btn btn-outline-light btn-sm" type="submit">
            Cari
        </button>
    </form>
    

    <a href="{{ route('admin.laptop.create') }}"
       class="btn btn-primary btn-sm">
        + Tambah Laptop
    </a>
</div>


    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle text-white mb-0">

            <thead class="border-bottom border-light">
                <tr class="text-uppercase small text-light">
                    <th>Kode</th>
                    <th>Merk</th>
                    <th>Tipe</th>
                    <th>Spesifikasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($laptops as $laptop)
                <tr>

                    <td class="fw-semibold">
                        {{ $laptop->kode_laptop }}
                    </td>

                    <td>{{ $laptop->merk }}</td>
                    <td>{{ $laptop->tipe }}</td>
                    <td>{{ $laptop->spesifikasi }}</td>
                    <td>{{ $laptop->kondisi }}</td>

                    {{-- STATUS --}}
                    <td>
                        @if($laptop->status == 'tersedia')
                            <span class="badge bg-success">
                                Tersedia
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Dipinjam
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="text-center">
                        <a href="{{ route('admin.laptop.edit', $laptop->id) }}"
                           class="btn btn-outline-warning btn-sm me-1 ">
                            Edit
                        </a>

                        <form action="{{ route('admin.laptop.destroy', $laptop->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin hapus laptop?')">
                                Hapus
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection
