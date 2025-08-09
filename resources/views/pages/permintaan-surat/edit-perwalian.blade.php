@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Perwalian
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Perwalian">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Lampiran KTP</label>
                    <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if (optional($item->suratPerwalian)->lampiran_ktp)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratPerwalian->lampiran_ktp) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lampiran KK</label>
                    <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if (optional($item->suratPerwalian)->lampiran_kk)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratPerwalian->lampiran_kk) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if (optional($item->suratPerwalian)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratPerwalian->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Anak -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ANAK / YANG DIWAKILKAN</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" name="nik" id="nik" class="form-control"
                                value="{{ old('nik', optional($item->suratPerwalian)->nik ?? $item->nik) }}"
                                placeholder="Masukkan NIK Anak" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                value="{{ old('nama', optional($item->suratPerwalian)->nama ?? $item->nama) }}"
                                placeholder="Masukkan Nama Anak" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ optional($item->suratPerwalian)->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ optional($item->suratPerwalian)->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                value="{{ old('tempat_lahir', optional($item->suratPerwalian)->tempat_lahir) }}"
                                placeholder="Masukkan Tempat Lahir Anak" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', optional($item->suratPerwalian)->tanggal_lahir) }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Anak</label>
                            <textarea name="alamat" id="alamat" rows="3" class="form-control" required
                                placeholder="Contoh: Jl. Kebun Raya, Rt. 002, Rw. 003, Ds. Sejahtera, Kec. Damai">{{ old('alamat', optional($item->suratPerwalian)->alamat) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Wali -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA WALI</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nik_wali" class="form-label">NIK Wali</label>
                            <input type="text" name="nik_wali" id="nik_wali" class="form-control"
                                value="{{ old('nik_wali', optional($item->suratPerwalian)->nik_wali) }}"
                                placeholder="Masukkan NIK Wali" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_wali" class="form-label">Nama Wali</label>
                            <input type="text" name="nama_wali" id="nama_wali" class="form-control"
                                value="{{ old('nama_wali', optional($item->suratPerwalian)->nama_wali) }}"
                                placeholder="Masukkan Nama Wali" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kelamin_wali" class="form-label">Jenis Kelamin Wali</label>
                            <select name="jenis_kelamin_wali" id="jenis_kelamin_wali" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ optional($item->suratPerwalian)->jenis_kelamin_wali == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ optional($item->suratPerwalian)->jenis_kelamin_wali == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tempat_lahir_wali" class="form-label">Tempat Lahir Wali</label>
                            <input type="text" name="tempat_lahir_wali" id="tempat_lahir_wali" class="form-control"
                                value="{{ old('tempat_lahir_wali', optional($item->suratPerwalian)->tempat_lahir_wali) }}"
                                placeholder="Masukkan Tempat Lahir Wali" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir_wali" class="form-label">Tanggal Lahir Wali</label>
                            <input type="date" name="tanggal_lahir_wali" id="tanggal_lahir_wali" class="form-control"
                                value="{{ old('tanggal_lahir_wali', optional($item->suratPerwalian)->tanggal_lahir_wali) }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="pekerjaan_wali" class="form-label">Pekerjaan Wali</label>
                            <input type="text" name="pekerjaan_wali" id="pekerjaan_wali" class="form-control"
                                value="{{ old('pekerjaan_wali', optional($item->suratPerwalian)->pekerjaan_wali) }}"
                                placeholder="Masukkan Pekerjaan Wali" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat_wali" class="form-label">Alamat Wali</label>
                            <textarea name="alamat_wali" id="alamat_wali" rows="3" class="form-control" required
                                placeholder="Contoh: Jl. Merdeka, Rt. 005, Rw. 006, Ds. Harmoni">{{ old('alamat_wali', optional($item->suratPerwalian)->alamat_wali) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="card-footer d-flex justify-content-end" style="gap: 10px;">
                <a href="{{ route('permintaan-surat.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Ubah
                </button>
            </div>
        </div>
    </form>
@endsection
