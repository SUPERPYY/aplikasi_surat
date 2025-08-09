@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Surat Keterangan Kematian
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Kematian">

                <!-- Lampiran -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Lampiran KTP</label>
                                <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Surat Pengantar RT/RW</label>
                                <input type="file" name="lampiran_pengantar" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Utama -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nik" class="form-label">NIK</label>
                                    <input type="text" name="nik" id="nik" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <input type="text" name="agama" id="agama" class="form-control" required>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tempat_meninggal" class="form-label">Tempat Meninggal</label>
                                    <input type="text" name="tempat_meninggal" id="tempat_meninggal" class="form-control"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_meninggal" class="form-label">Tanggal Meninggal</label>
                                    <input type="date" name="tanggal_meninggal" id="tanggal_meninggal"
                                        class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="penyebab_kematian" class="form-label">Penyebab Kematian</label>
                                    <input type="text" name="penyebab_kematian" id="penyebab_kematian"
                                        class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_dikebumikan" class="form-label">Tanggal Dikebumikan</label>
                                    <input type="date" name="tanggal_dikebumikan" id="tanggal_dikebumikan"
                                        class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea name="alamat" id="alamat" rows="3" class="form-control"
                                        placeholder="Contoh: Jl. Singajaya, Rt. 001, Rw. 001, Ds. Panjampang Bahagia, Kec. Simpur, Kab. Hss" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="card-footer d-flex justify-content-end" style="gap: 10px;">
                        <a href="{{ route('permintaan-surat.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i> Buat
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
