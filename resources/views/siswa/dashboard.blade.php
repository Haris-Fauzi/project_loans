@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5 text-white">
        <h1>Halo, {{ Auth::user()->name }}!</h1>
        <p>Selamat datang di dashboard peminjaman laptop.</p>
        <a href="{{ route('siswa.peminjaman.create') }}" class="btn btn-primary btn-lg">
            Ajukan Peminjaman Baru
        </a>
    </div>

    <div class="glass p-4 text-white">
        <h3 class="mb-4">Daftar Peminjaman Kamu</h3>
        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle text-white">
                <thead class="border-bottom">
                    <tr>
                        <th>No</th>
                        <th>Laptop</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong>{{ $item->laptop->kode_laptop }}</strong><br>
                                <small class="text-light text-dark">{{ $item->laptop->merk }} {{ $item->laptop->tipe }}</small>
                            </td>
                            <td>{{ $item->tanggal_pinjam }}</td>
                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($item->status == 'disetujui')
                                    <span class="badge bg-primary">Dipinjam</span>
                                @elseif($item->status == 'dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
