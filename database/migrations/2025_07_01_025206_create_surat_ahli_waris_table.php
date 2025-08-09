<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_ahli_waris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_surat_id')->constrained('permintaan_surat')->onDelete('cascade');
            $table->string('nik', 16);
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            
            $table->string('nik_alm', 16);
            $table->string('nama_alm');
            $table->enum('jenis_kelamin_alm', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir_alm');
            $table->date('tanggal_lahir_alm');
            $table->string('agama_alm');
            $table->text('alamat_alm');

            $table->string('lampiran_ktp')->nullable();
            $table->string('lampiran_kk')->nullable();
            $table->string('lampiran_pengantar')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_ahli_waris');
    }
};
