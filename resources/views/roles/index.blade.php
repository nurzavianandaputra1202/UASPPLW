@extends('layouts.app')

@section('title', 'Master Role')

@section('content')
<div class="card">

    <div class="card-body">
        <!-- Baris Pencarian (Kiri) & Tombol Tambah (Kanan) Sejajar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <form action="{{ route('roles.index') }}" method="GET" class="flex-grow-1" style="max-width: 450px;">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau deskripsi role..."
                           aria-label="Cari role"
                           maxlength="255"
                           value="{{ $search }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if ($search !== '')
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>

                @error('search')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </form>

            <div>
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Role
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama Role</th>
                        <th>Deskripsi</th>
                        <th>Jenis</th>
                        <th style="width: 180px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>
                                {{ $roles->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ ucfirst($role->nama_role) }}
                                </span>
                            </td>

                            <td>{{ $role->deskripsi ?? '-' }}</td>

                            <td>
                                @if ($role->isCore())
                                    <span class="badge text-bg-success">
                                        Role Inti
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        Role Tambahan
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('roles.edit', $role) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Ubah
                                    </a>

                                    @unless ($role->isCore())
                                        <form action="{{ route('roles.destroy', $role) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                @if ($search !== '')
                                    Tidak ada role yang sesuai dengan pencarian "{{ $search }}".
                                @else
                                    Belum ada data role.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $roles->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection