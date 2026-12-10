@extends('layouts.app')

@section('content')
<div class="page-heading mb-3">
    <h3>Verifikasi Pembayaran</h3>
</div>

<div class="page-content">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            {{-- Baris Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <form method="GET"
                      action="{{ route('admin.verifikasi-pembayaran.index') }}"
                      class="d-flex"
                      style="min-width: 320px; max-width: 450px; width: 100%;">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari no. pesanan atau pelanggan..."
                        >
                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Jenis Properti</th>
                            <th>Metode Pembayaran</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran as $item)
                            <tr>
                                <td>
                                    {{ $pembayaran->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    {{ $item->pemesanan->nomor_pemesanan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->pemesanan->pelanggan->nama_lengkap ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->pemesanan->jenisProperti->nama_jenis ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->metode_pembayaran }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $item->status_pembayaran }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.verifikasi-pembayaran.show', $item) }}"
                                        class="btn btn-primary btn-sm text-nowrap"
                                    >
                                        <i class="bi bi-check2-square me-1"></i> Periksa
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Tidak ada pembayaran yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if ($pembayaran->hasPages())
                <div class="mt-3">
                    {{ $pembayaran->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection