@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Surat Keterangan Pindah
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Pindah">

                <!-- Lampiran -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Lampiran KTP</label>
                                <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lampiran KK</label>
                                <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Surat Pengantar RT/RW</label>
                                <input type="file" name="lampiran_pengantar" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Data --}}
                <div class="card">
                    <div class="card-header fw-semibold">DATA PEMOHON</div>
                    <div class="card-body">
                        <div class="row g-3">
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
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <input type="text" name="agama" id="agama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status_perkawinan" class="form-label">Status Perkawinan</label>
                                    <select name="status_perkawinan" id="status_perkawinan" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Belum Kawin">Belum Kawin</option>
                                        <option value="Kawin">Kawin</option>
                                        <option value="Cerai Hidup">Cerai</option>
                                        <option value="Cerai Mati">Janda/Duda</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="kewarganegaraan" class="form-label">Kewarganegaraan</label>
                                    <input type="text" name="kewarganegaraan" id="kewarganegaraan" class="form-control" placeholder="Contoh: Indonesia" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat_asal" class="form-label">Alamat Asal</label>
                                    <textarea name="alamat_asal" id="alamat_asal" class="form-control" rows="3" placeholder="Contoh: Jl. Singajaya, RT 001 RW 001, Ds. Panjampang Bahagia, Kec. Simpur, Kab. HSS, Prov. Kalsel" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat_tujuan" class="form-label">Alamat Tujuan</label>
                                    <textarea name="alamat_tujuan" id="alamat_tujuan" class="form-control" rows="3" placeholder="Contoh: Jl. Pelita, RT 002 RW 002, Ds. Amanah, Kec. Kandangan, Kab. HSS, Prov. Kalsel" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_pindah" class="form-label">Tanggal Pindah</label>
                                    <input type="date" name="tanggal_pindah" id="tanggal_pindah" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alasan_pindah" class="form-label">Alasan Pindah</label>
                                    <input type="text" name="alasan_pindah" id="alasan_pindah" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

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
