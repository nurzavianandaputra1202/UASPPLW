<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PenugasanController extends Controller
{
    // Menampilkan pesanan yang siap atau sedang dikerjakan.
    public function index(Request $request)
    {
        Gate::authorize('manage-master-data');

        $search = $request->input('search');

        $pemesanan = DB::table('pemesanan as p')
            ->join('users as u', 'u.id', '=', 'p.pelanggan_id')
            ->whereIn('p.status_pemesanan', [
                'Siap Dikerjakan',
                'Dalam Pengerjaan',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('p.nomor_pemesanan', 'ilike', "%{$search}%")
                      ->orWhere('u.name', 'ilike', "%{$search}%");
                });
            })
            ->select(
                'p.id',
                'p.nomor_pemesanan',
                'p.status_pemesanan',
                'p.tanggal_jadwal',
                'p.jam_mulai',
                'p.alamat_pengerjaan',
                'u.name as nama_pelanggan'
            )
            ->orderBy('p.tanggal_jadwal')
            ->orderBy('p.jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('penugasan.index', compact(
            'pemesanan',
            'search'
        ));
    }

    // Menampilkan detail pesanan dan pilihan petugas.
    public function show(int $pemesanan)
    {
        Gate::authorize('manage-master-data');

        $pesanan = DB::table('pemesanan as p')
            ->join('users as u', 'u.id', '=', 'p.pelanggan_id')
            ->where('p.id', $pemesanan)
            ->select(
                'p.*',
                'u.name as nama_pelanggan'
            )
            ->first();

        abort_if(!$pesanan, 404);

        abort_unless(
            in_array($pesanan->status_pemesanan, [
                'Siap Dikerjakan',
                'Dalam Pengerjaan',
            ], true),
            422,
            'Pesanan belum siap untuk ditugaskan.'
        );

        // Petugas yang sudah pernah ditugaskan pada pesanan ini
        // tidak ditampilkan lagi sebagai pilihan.
        $rolePetugas = DB::table('roles')
            ->whereRaw('LOWER(nama_role) = ?', ['petugas'])
            ->value('id');

        abort_unless($rolePetugas, 500, 'Role petugas tidak ditemukan.');

        $petugas = DB::table('users as u')
            ->where('u.role_id', $rolePetugas)
            ->where('u.is_active', true)
            ->whereNotExists(function ($query) use ($pemesanan) {
                $query->select(DB::raw(1))
                    ->from('penugasan as t')
                    ->whereColumn('t.petugas_id', 'u.id')
                    ->where('t.pemesanan_id', $pemesanan);
            })
            ->select('u.id', 'u.name')
            ->orderBy('u.name')
            ->get();

        $penugasan = DB::table('penugasan as t')
            ->join('users as u', 'u.id', '=', 't.petugas_id')
            ->where('t.pemesanan_id', $pemesanan)
            ->select(
                't.id',
                't.status_penugasan',
                't.alasan_penolakan',
                't.waktu_penugasan',
                'u.name as nama_petugas'
            )
            ->orderByDesc('t.id')
            ->get();

        return view('penugasan.show', compact(
            'pesanan',
            'petugas',
            'penugasan'
        ));
    }

    // Menyimpan penugasan satu atau beberapa petugas.
    public function store(Request $request, int $pemesanan)
    {
        Gate::authorize('manage-master-data');

        $data = $request->validate([
            'petugas_ids' => ['required', 'array', 'min:1'],
            'petugas_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $pemesanan,
            $data
        ) {
            $pesanan = DB::table('pemesanan')
                ->where('id', $pemesanan)
                ->lockForUpdate()
                ->first();

            abort_if(!$pesanan, 404);

            if (!in_array($pesanan->status_pemesanan, [
                'Siap Dikerjakan',
                'Dalam Pengerjaan',
            ], true)) {
                throw ValidationException::withMessages([
                    'petugas_ids' => 'Pesanan ini belum dapat ditugaskan.',
                ]);
            }

            $rolePetugas = DB::table('roles')
                ->whereRaw('LOWER(nama_role) = ?', ['petugas'])
                ->value('id');

            $petugasValid = DB::table('users')
                ->whereIn('id', $data['petugas_ids'])
                ->where('role_id', $rolePetugas)
                ->where('is_active', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (count($petugasValid) !== count($data['petugas_ids'])) {
                throw ValidationException::withMessages([
                    'petugas_ids' => 'Pastikan semua akun yang dipilih merupakan petugas aktif.',
                ]);
            }

            $sudahDitugaskan = DB::table('penugasan')
                ->where('pemesanan_id', $pemesanan)
                ->whereIn('petugas_id', $petugasValid)
                ->exists();

            if ($sudahDitugaskan) {
                throw ValidationException::withMessages([
                    'petugas_ids' => 'Ada petugas yang sudah pernah ditugaskan pada pesanan ini.',
                ]);
            }

            foreach ($petugasValid as $petugasId) {
                $penugasanId = DB::table('penugasan')->insertGetId([
                    'pemesanan_id' => $pemesanan,
                    'petugas_id' => $petugasId,
                    'admin_id' => $request->user()->id,
                    'status_penugasan' => 'Menunggu Konfirmasi',
                    'waktu_penugasan' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('pekerjaan')->insert([
                    'penugasan_id' => $penugasanId,
                    'status_pekerjaan' => 'Menunggu Pengerjaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('admin.penugasan.show', $pemesanan)
            ->with('success', 'Petugas berhasil ditugaskan.');
    }
}
