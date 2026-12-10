
@extends('layouts.app')

@section('title', 'Atur Petugas')

@section('content')
<div class="container-fluid">

    <div class="card mb-3">
        <div class="card-header">
            <h5>Detail Pesanan</h5>
        </div>

        <div class="card-body">
            <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pemesanan }}</p>
            <p><strong>Pelanggan:</strong> {{ $pesanan->nama_pelanggan }}</p>
            <p><strong>Tanggal:</strong> {{ $pesanan->tanggal_jadwal }}</p>
            <p><strong>Jam:</strong> {{ $pesanan->jam_mulai }}</p>
            <p><strong>Alamat:</strong> {{ $pesanan->alamat_pengerjaan }}</p>
            <p><strong>Status:</strong> {{ $pesanan->status_pemesanan }}</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5>Petugas yang Sudah Ditugaskan</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Petugas</th>
                        <th>Status Penugasan</th>
                        <th>Alasan Penolakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($penugasan as $item)
                        <tr>
                            <td>{{ $item->nama_petugas }}</td>
                            <td>{{ $item->status_penugasan }}</td>
                            <td>{{ $item->alasan_penolakan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada petugas yang ditugaskan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Tambah Petugas</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.penugasan.store', $pesanan->id) }}">

                @csrf

                <label class="form-label">
                    Pilih Petugas
                </label>

                @forelse ($petugas as $item)
                    <div class="form-check mb-2">
                        <input class="form-check-input"
                               type="checkbox"
                               name="petugas_ids[]"
                               value="{{ $item->id }}"
                               id="petugas{{ $item->id }}">

                        <label class="form-check-label"
                               for="petugas{{ $item->id }}">
                            {{ $item->name }}
                        </label>
                    </div>
                @empty
                    <p class="text-muted">
                        Tidak ada petugas aktif yang tersedia.
                    </p>
                @endforelse

                @if ($petugas->isNotEmpty())
                    <button type="submit" class="btn btn-primary mt-3">
                        Simpan Penugasan
                    </button>
                @endif

                <a href="{{ route('admin.penugasan.index') }}"
                   class="btn btn-secondary mt-3">
                    Kembali
                </a>
            </form>
        </div>
    </div>

</div>
@endsection
