
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status_pemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->string('status_sebelumnya')->nullable();

            $table->string('status_baru');

            $table->foreignId('diubah_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index('pemesanan_id');
            $table->index('diubah_oleh');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pemesanan');
    }
};
