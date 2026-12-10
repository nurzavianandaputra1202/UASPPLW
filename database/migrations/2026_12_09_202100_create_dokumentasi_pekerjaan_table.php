
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_pekerjaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pekerjaan_id')
                ->constrained('pekerjaan')
                ->restrictOnDelete();

            $table->enum('jenis_foto', [
                'sebelum',
                'sesudah',
            ]);

            $table->string('path_foto', 255);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index([
                'pekerjaan_id',
                'jenis_foto',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_pekerjaan');
    }
};
