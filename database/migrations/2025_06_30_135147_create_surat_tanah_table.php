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
        Schema::create('surat_tanah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_surat_id')->constrained('permintaan_surat')->onDelete('cascade');
            $table->string('nik', 16);
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('pekerjaan');
            $table->text('alamat');

            $table->string('luas_tanah');
            $table->text('alamat_tanah');
            $table->string('jenis_penggunaan');

            $table->string('lampiran_ktp')->nullable();
            $table->string('lampiran_tanah')->nullable();
            $table->string('lampiran_pengantar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_tanah');
    }
};
