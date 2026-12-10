@extends('layouts.app')

@section('title', 'Penugasan Petugas')

@section('content')
<div class="page-heading mb-3">
    <h3>Penugasan Petugas</h3>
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
                      action="{{ route('admin.penugasan.index') }}"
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
                            placeholder="Cari nomor pesanan atau pelanggan..."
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
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pemesanan as $item)
                            <tr>
                                <td>
                                    {{ $pemesanan->firstItem() + $loop->index }}
                                </td>
                                <td class="fw-semibold text-nowrap">
                                    {{ $item->nomor_pemesanan }}
                                </td>
                                <td>
                                    {{ $item->nama_pelanggan }}
                                </td>
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->tanggal_jadwal)->format('d/m/Y') }}
                                </td>
                                <td class="text-nowrap">
                                    {{ substr($item->jam_mulai, 0, 5) }}
                                </td>
                                <td>
                                    @if ($item->status_pemesanan === 'Siap Dikerjakan')
                                        <span class="badge bg-info text-dark">
                                            {{ $item->status_pemesanan }}
                                        </span>
                                    @else
                                        <span class="badge bg-primary">
                                            {{ $item->status_pemesanan }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.penugasan.show', $item->id) }}"
                                       class="btn btn-primary btn-sm text-nowrap">
                                        <i class="bi bi-person-plus-fill me-1"></i> Atur Petugas
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada pesanan yang siap dikerjakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemesanan->hasPages())
                <div class="mt-3">
                    {{ $pemesanan->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection