
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            // Petugas yang menerima pekerjaan
            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Admin yang memberikan penugasan
            $table->foreignId('admin_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('status_penugasan', 50)
                ->default('Menunggu Konfirmasi');

            $table->text('alasan_penolakan')->nullable();

            $table->timestamp('waktu_penugasan')
                ->useCurrent();

            $table->timestamp('waktu_respons')->nullable();

            $table->timestamps();

            // Mencegah petugas yang sama ditugaskan
            // dua kali pada pesanan yang sama.
            $table->unique(
                ['pemesanan_id', 'petugas_id'],
                'penugasan_pemesanan_petugas_unique'
            );

            $table->index('petugas_id');
            $table->index('status_penugasan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
