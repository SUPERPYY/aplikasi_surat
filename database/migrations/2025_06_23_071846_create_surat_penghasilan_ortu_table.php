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
        Schema::create('surat_penghasilan_ortu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_surat_id')->constrained('permintaan_surat')->onDelete('cascade');
            $table->string('nik', 16);
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');

            $table->string('nik_ortu', 16);
            $table->string('nama_ortu');
            $table->enum('jenis_kelamin_ortu', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir_ortu');
            $table->date('tanggal_lahir_ortu');
            $table->string('pekerjaan_ortu');

            $table->decimal('penghasilan', 15, 2);
            $table->text('alamat');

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
        Schema::dropIfExists('surat_penghasilan_ortu');
    }
};
