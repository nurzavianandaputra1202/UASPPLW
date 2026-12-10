@extends('layouts.pekerjaan')

@section('title', 'Detail Pekerjaan')

@section('work-content')

@php
    $hasFotoSebelum = $dokumen->contains(
        'jenis_foto', 'sebelum'
    );

    $canRespond = $rules->canRespond(
        $tugas->status_penugasan,
        $pemesanan->status_pemesanan,
        $pembayaranLunas
    ) && $pekerjaan->status_pekerjaan === 'Menunggu Pengerjaan';

    $canDepart = $rules->canDepart(
        $tugas->status_penugasan,
        $pekerjaan->status_pekerjaan,
        $pemesanan->status_pemesanan,
        $pembayaranLunas
    );

    $canStart = $rules->canStart(
        $tugas->status_penugasan,
        $pekerjaan->status_pekerjaan,
        $pemesanan->status_pemesanan,
        $pembayaranLunas,
        true
    );

    $canFinish = $rules->canFinish(
        $tugas->status_penugasan,
        $pekerjaan->status_pekerjaan,
        $pemesanan->status_pemesanan,
        $pembayaranLunas,
        $hasFotoSebelum,
        true
    );
@endphp

<a href="{{ route('petugas.pekerjaan.index') }}"
   class="btn btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left"></i>
    Kembali ke Daftar Penugasan
</a>

<div class="page-banner mb-4">

    <span class="badge bg-white text-primary mb-3">
        Detail Pekerjaan
    </span>

    <h2 class="fw-bold">
        {{ $pemesanan->nomor_pemesanan }}
    </h2>

    <p class="mb-0 opacity-75">
        Kelola progres dan dokumentasi pekerjaan.
    </p>

</div>

<div class="row g-4">

    {{-- Informasi Pemesanan --}}
    <div class="col-lg-7">

        <div class="card work-card mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-info-circle"></i>
                    Informasi Pemesanan
                </h5>

                <table class="table">

                    <tr>
                        <th>Nomor Pemesanan</th>
                        <td>{{ $pemesanan->nomor_pemesanan }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pengerjaan</th>
                        <td>
                            {{ \Carbon\Carbon::parse(
                                $pemesanan->tanggal_jadwal
                            )->format('d/m/Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jam Mulai</th>
                        <td>
                            {{ substr($pemesanan->jam_mulai, 0, 5) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Estimasi Selesai</th>
                        <td>
                            {{ substr(
                                $pemesanan->estimasi_selesai,
                                0,
                                5
                            ) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pemesanan->alamat_pengerjaan }}</td>
                    </tr>

                    <tr>
                        <th>Catatan Pelanggan</th>
                        <td>
                            {{ $pemesanan->catatan_pelanggan ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Pembayaran</th>
                        <td>
                            @if ($pembayaranLunas)

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Belum Lunas
                                </span>

                            @endif
                        </td>
                    </tr>

                </table>

            </div>
        </div>

        {{-- Status Pekerjaan --}}
        <div class="card work-card mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-clipboard-check"></i>
                    Status Pekerjaan
                </h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">
                                Pemesanan
                            </small>

                            <div class="fw-semibold mt-2">
                                {{ $pemesanan->status_pemesanan }}
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">
                                Penugasan
                            </small>

                            <div class="fw-semibold mt-2">
                                {{ $tugas->status_penugasan }}
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">
                                Pekerjaan
                            </small>

                            <div class="fw-semibold mt-2">
                                {{ $pekerjaan->status_pekerjaan }}
                            </div>

                        </div>
                    </div>

                </div>

                @if ($tugas->alasan_penolakan)

                    <div class="alert alert-danger mt-3 mb-0">

                        <strong>Alasan Penolakan:</strong>

                        <p class="mb-0">
                            {{ $tugas->alasan_penolakan }}
                        </p>

                    </div>

                @endif

            </div>
        </div>

        {{-- Dokumentasi Pekerjaan --}}
        <div class="card work-card mb-4">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-camera"></i>
                    Dokumentasi Pekerjaan
                </h5>

                <div class="row g-3">

                    @forelse ($dokumen as $foto)

                        <div class="col-md-6">

                            <div class="border rounded overflow-hidden">

                                <a href="{{ route(
                                    'petugas.pekerjaan.photo',
                                    [$tugas->id, $foto->id]
                                ) }}"
                                   target="_blank"
                                   rel="noopener noreferrer">

                                    <img
                                        src="{{ route(
                                            'petugas.pekerjaan.photo',
                                            [$tugas->id, $foto->id]
                                        ) }}"
                                        alt="Foto {{ $foto->jenis_foto }} pekerjaan"
                                        class="w-100"
                                        loading="lazy"
                                        style="height: 200px; object-fit: cover;"
                                    >

                                </a>

                                <div class="p-3">

                                    <span class="badge bg-primary">

                                        {{ ucfirst($foto->jenis_foto) }}
                                        Pekerjaan

                                    </span>

                                    <p class="small text-muted mt-2 mb-0">

                                        {{ $foto->keterangan ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-center py-4">

                            <i class="bi bi-images display-5 text-muted"></i>

                            <p class="text-muted mt-3 mb-0">
                                Belum ada dokumentasi pekerjaan.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>
        </div>

        {{-- Catatan Petugas --}}
        @if ($pekerjaan->catatan_petugas)

            <div class="card work-card mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold">
                        Catatan Petugas
                    </h5>

                    <p class="mb-0">
                        {{ $pekerjaan->catatan_petugas }}
                    </p>

                </div>

            </div>

        @endif

    </div>

    {{-- Panel Tindakan --}}
    <div class="col-lg-5">

        <div class="card work-card">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-tools"></i>
                    Tindakan Pekerjaan
                </h5>

                {{-- Terima atau Tolak --}}
                @if ($canRespond)

                    <div class="alert alert-info">
                        Silakan menerima atau menolak penugasan.
                    </div>

                    <form action="{{ route(
                        'petugas.pekerjaan.respond',
                        $tugas->id
                    ) }}" method="POST">

                        @csrf

                        <input type="hidden"
                               name="status"
                               value="Diterima">

                        <button type="submit"
                                class="btn btn-success w-100 mb-3"
                                onclick="return confirm('Terima penugasan ini?')">

                            <i class="bi bi-check-circle"></i>
                            Terima Penugasan

                        </button>

                    </form>

                    <hr>

                    <form action="{{ route(
                        'petugas.pekerjaan.respond',
                        $tugas->id
                    ) }}" method="POST">

                        @csrf

                        <input type="hidden"
                               name="status"
                               value="Ditolak">

                        <label class="form-label">
                            Alasan Penolakan
                        </label>

                        <textarea
                            name="alasan_penolakan"
                            class="form-control mb-3"
                            rows="3"
                            maxlength="1000"
                            required
                            placeholder="Masukkan alasan penolakan..."
                        >{{ old('alasan_penolakan') }}</textarea>

                        <button type="submit"
                                class="btn btn-outline-danger w-100"
                                onclick="return confirm('Tolak penugasan ini?')">

                            <i class="bi bi-x-circle"></i>
                            Tolak Penugasan

                        </button>

                    </form>

                {{-- Menuju Lokasi --}}
                @elseif ($canDepart)

                    <div class="alert alert-success">

                        Penugasan telah diterima.
                        Kamu dapat berangkat menuju lokasi.

                    </div>

                    <form action="{{ route(
                        'petugas.pekerjaan.depart',
                        $tugas->id
                    ) }}" method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-primary w-100"
                                onclick="return confirm('Berangkat menuju lokasi?')">

                            <i class="bi bi-geo-alt"></i>
                            Menuju Lokasi

                        </button>

                    </form>

                {{-- Mulai Pekerjaan --}}
                @elseif ($canStart)

                    <div class="alert alert-info">

                        Unggah dokumentasi kondisi sebelum
                        pekerjaan dimulai.

                    </div>

                    <form action="{{ route(
                        'petugas.pekerjaan.start',
                        $tugas->id
                    ) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <label class="form-label">
                            Foto Sebelum Pekerjaan
                        </label>

                        <input
                            type="file"
                            name="foto"
                            class="form-control mb-2"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >

                        <small class="text-muted">
                            JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </small>

                        <label class="form-label mt-3">
                            Keterangan Foto
                        </label>

                        <textarea
                            name="keterangan"
                            class="form-control mb-3"
                            maxlength="1000"
                            rows="3"
                            placeholder="Keterangan kondisi awal..."
                        >{{ old('keterangan') }}</textarea>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-play-circle"></i>
                            Mulai Pekerjaan

                        </button>

                    </form>

                {{-- Selesaikan Pekerjaan --}}
                @elseif ($canFinish)

                    <div class="alert alert-warning">

                        Pekerjaan sedang berlangsung.
                        Unggah dokumentasi setelah pekerjaan selesai.

                    </div>

                    <form action="{{ route(
                        'petugas.pekerjaan.finish',
                        $tugas->id
                    ) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <label class="form-label">
                            Foto Sesudah Pekerjaan
                        </label>

                        <input
                            type="file"
                            name="foto"
                            class="form-control mb-2"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >

                        <small class="text-muted">
                            JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </small>

                        <label class="form-label mt-3">
                            Keterangan Foto
                        </label>

                        <textarea
                            name="keterangan"
                            class="form-control mb-3"
                            maxlength="1000"
                            rows="2"
                        >{{ old('keterangan') }}</textarea>

                        <label class="form-label">
                            Catatan Pekerjaan
                        </label>

                        <textarea
                            name="catatan_petugas"
                            class="form-control mb-3"
                            rows="4"
                            maxlength="2000"
                            required
                            placeholder="Jelaskan hasil pekerjaan..."
                        >{{ old('catatan_petugas') }}</textarea>

                        <button type="submit"
                                class="btn btn-success w-100"
                                onclick="return confirm('Selesaikan pekerjaan ini?')">

                            <i class="bi bi-check-circle"></i>
                            Selesaikan Pekerjaan

                        </button>

                    </form>

                {{-- Pekerjaan Selesai --}}
                @elseif (
                    $pekerjaan->status_pekerjaan === 'Selesai'
                )

                    <div class="text-center py-4">

                        <i class="bi bi-check-circle-fill
                                  text-success display-4"></i>

                        <h5 class="fw-bold mt-3">
                            Pekerjaan Selesai
                        </h5>

                        <p class="text-muted mb-0">
                            Dokumentasi dan hasil pekerjaan
                            telah berhasil disimpan.
                        </p>

                    </div>

                @elseif (
                    $tugas->status_penugasan === 'Ditolak'
                )

                    <div class="alert alert-danger mb-0">
                        Penugasan telah ditolak.
                    </div>

                @elseif (
                    $tugas->status_penugasan === 'Dibatalkan'
                )

                    <div class="alert alert-secondary mb-0">
                        Penugasan telah dibatalkan.
                    </div>

                @elseif (!$pembayaranLunas)

                    <div class="alert alert-danger mb-0">
                        Pembayaran belum terverifikasi.
                        Pekerjaan belum dapat dilaksanakan.
                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Tidak ada tindakan yang tersedia
                        pada status saat ini.
                    </div>

                @endif

            </div>
        </div>

    </div>

</div>

@endsection