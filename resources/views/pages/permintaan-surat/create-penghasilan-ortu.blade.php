@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase"><i class="fas fa-envelope"></i> Surat Keterangan Penghasilan Orang Tua
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Penghasilan Orang Tua">

                <!-- Lampiran -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Lampiran KK</label>
                                <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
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

                {{-- Data Anak --}}
                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA ANAK</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik">NIK</label>
                                    <input type="text" name="nik" id="nik" class="form-control"
                                        placeholder="Masukkan NIK" required>
                                </div>
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control"
                                        placeholder="Masukkan Nama Lengkap" required>
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea name="alamat" id="alamat" rows="3" class="form-control"
                                        placeholder="Contoh: Jl. Singajaya, Rt. 001, Rw. 001, Ds. Panjampang Bahagia, Kec. Simpur, Kab. HSS" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Data Orang Tua --}}
                <div class="card">
                    <div class="card-header fw-semibold">DATA ORANG TUA</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik_ortu">NIK Orang Tua</label>
                                    <input type="text" name="nik_ortu" id="nik_ortu" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="nama_ortu">Nama Orang Tua</label>
                                    <input type="text" name="nama_ortu" id="nama_ortu" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin_ortu">Jenis Kelamin</label>
                                    <select name="jenis_kelamin_ortu" id="jenis_kelamin_ortu" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tempat_lahir_ortu">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir_ortu" id="tempat_lahir_ortu"
                                        class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir_ortu">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir_ortu" id="tanggal_lahir_ortu"
                                        class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="pekerjaan_ortu">Pekerjaan Orang Tua</label>
                                    <input type="text" name="pekerjaan_ortu" id="pekerjaan_ortu" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="penghasilan">Penghasilan Orang Tua (per bulan)</label>
                                    <input type="number" name="penghasilan" id="penghasilan" class="form-control"
                                        placeholder="Contoh: 2000000" required>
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
