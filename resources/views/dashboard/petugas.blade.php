@extends('layouts.user-dashboard')

@section('title', 'Dashboard Petugas')

@section('dashboard-content')

<div class="welcome-banner mb-4">

    <span class="badge bg-white text-primary mb-3">
        Petugas
    </span>

    <h2 class="fw-bold">
        Selamat datang, {{ Auth::user()->name }}!
    </h2>

    <p class="mb-0 opacity-75">
        Kelola penugasan, jadwal kerja, dan
        dokumentasi pekerjaan kamu di CleanCare.
    </p>

</div>

<h5 class="fw-bold mb-3">Ringkasan Pekerjaan</h5>

<div class="row g-3 mb-4">

    @php
        $statistics = [
            ['Total Penugasan', 'bi-clipboard-check', 'primary'],
            ['Menunggu Konfirmasi', 'bi-hourglass-split', 'warning'],
            ['Jadwal Hari Ini / Mendatang', 'bi-calendar-event', 'info'],
            ['Pekerjaan Berlangsung', 'bi-tools', 'danger'],
            ['Pekerjaan Selesai', 'bi-check-circle', 'success'],
        ];
    @endphp

    @foreach ($statistics as [$label, $icon, $color])

        <div class="col-6 col-md">

            <div class="card dashboard-card">
                <div class="card-body">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                    <h3 class="fw-bold">—</h3>

                    <small class="text-muted">
                        {{ $label }}
                    </small>

                </div>
            </div>

        </div>

    @endforeach

</div>

<h5 class="fw-bold mb-3">Menu Petugas</h5>

<div class="row g-3">

    @php
        $menus = [
            [
                'Penugasan Saya',
                'Lihat dan respons penugasan dari admin.',
                'bi-clipboard-check',
                'primary',
                'petugas.pekerjaan.index'
            ],
            [
                'Jadwal Kerja',
                'Lihat tanggal dan jam pengerjaan.',
                'bi-calendar-event',
                'info',
                null
            ],
            [
                'Pelaksanaan Pekerjaan',
                'Perbarui progres dan dokumentasi pekerjaan.',
                'bi-tools',
                'warning',
                'petugas.pekerjaan.index'
            ],
            [
                'Riwayat Pekerjaan',
                'Lihat seluruh riwayat pekerjaan kamu.',
                'bi-clock-history',
                'success',
                null
            ],
            [
                'Profil Akun',
                'Lihat informasi akun dan profil petugas.',
                'bi-person-circle',
                'secondary',
                null
            ],
        ];
    @endphp

    @foreach ($menus as [$label, $description, $icon, $color, $routeName])

        <div class="col-md-6 col-lg-4">

            <div class="card dashboard-card h-100">
                <div class="card-body p-4 d-flex flex-column">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                    <h5 class="fw-semibold">{{ $label }}</h5>

                    <p class="text-muted small">
                        {{ $description }}
                    </p>

                    <div class="mt-auto">
                        @if ($routeName && Route::has($routeName))
                            <a href="{{ route($routeName) }}"
                               class="btn btn-sm btn-{{ $color }}">
                                Buka Menu
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <span class="badge bg-light text-secondary border">
                                Belum terintegrasi
                            </span>
                        @endif
                    </div>

                </div>
            </div>

        </div>

    @endforeach

</div>

@endsection