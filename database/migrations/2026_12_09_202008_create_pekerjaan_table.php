
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penugasan_id')
                ->unique()
                ->constrained('penugasan')
                ->restrictOnDelete();

            $table->string('status_pekerjaan', 50)
                ->default('Menunggu Pengerjaan');

            $table->timestamp('waktu_mulai')->nullable();

            $table->timestamp('waktu_selesai')->nullable();

            $table->text('catatan_petugas')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pekerjaan');
    }
};
