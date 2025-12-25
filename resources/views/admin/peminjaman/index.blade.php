@extends('layouts.app')

@section('content')

<h3 class="text-white fw-bold mb-4">
    Data Peminjaman Laptop
</h3>

<div class="glass p-4 text-white">

    <div class="table-responsive">
        <table class="table align-middle text-white mb-0">

            <thead class="border-bottom border-light">
                <tr class="text-uppercase small text-light">
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Laptop</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th>Tgl Kembali</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $i => $item)
                <tr class="border-bottom border-secondary">

                    <td class="fw-semibold">
                        {{ $i + 1 }}
                    </td>

                    {{-- NAMA --}}
                    <td>
                        {{ $item->user->name }}
                    </td>

                    {{-- LAPTOP --}}
                    <td>
                        <div class="fw-semibold">
                            {{ $item->laptop->kode_laptop }}
                        </div>
                        <small class="text-light">
                            {{ $item->laptop->merk }}
                            {{ $item->laptop->tipe }}
                        </small>
                    </td>

                    {{-- TANGGAL --}}
                    <td class="text-light">
                        {{ $item->tanggal_pinjam }}
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($item->status === 'menunggu')
                            <span class="badge bg-warning text-dark px-3">
                                Menunggu
                            </span>
                        @elseif($item->status === 'disetujui')
                            <span class="badge bg-primary px-3">
                                Dipinjam
                            </span>
                        @elseif($item->status === 'dikembalikan')
                            <span class="badge bg-success px-3">
                                Dikembalikan
                            </span>
                        @else
                            <span class="badge bg-danger px-3">
                                Ditolak
                            </span>
                        @endif
                    </td>

                    {{-- KEMBALI --}}
                    <td class="text-light">
                        {{ $item->tanggal_kembali ?? '-' }}
                    </td>

                    {{-- AKSI --}}
                    <td class="text-center">

                        @if($item->status === 'menunggu')
                            <form action="/admin/peminjaman/{{ $item->id }}/approve"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-outline-success btn-sm">
                                    Setujui
                                </button>
                            </form>

                            <form action="/admin/peminjaman/{{ $item->id }}/reject"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm">
                                    Tolak
                                </button>
                            </form>

                        @elseif($item->status === 'disetujui')
                            <form action="/admin/peminjaman/{{ $item->id }}/kembali"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-outline-warning btn-sm"
                                    onclick="return confirm('Laptop sudah dikembalikan?')">
                                    Tandai Kembali
                                </button>
                            </form>
                        @else
                            <span class="text-muted">—</span>
                        @endif

                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection
