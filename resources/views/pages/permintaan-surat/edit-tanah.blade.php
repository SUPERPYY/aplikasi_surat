@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Tanah
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Tanah">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Lampiran KTP</label>
                    <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratTanah)->lampiran_ktp)
                        <small class="text-muted d-block mt-1">
                            File saat ini: <a href="{{ asset('storage/' . $item->suratTanah->lampiran_ktp) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lampiran Sertifikat Tanah</label>
                    <input type="file" name="lampiran_tanah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratTanah)->lampiran_tanah)
                        <small class="text-muted d-block mt-1">
                            File saat ini: <a href="{{ asset('storage/' . $item->suratTanah->lampiran_tanah) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratTanah)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">
                            File saat ini: <a href="{{ asset('storage/' . $item->suratTanah->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- INFORMASI TANAH -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA PEMOHON & TANAH</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control"
                            value="{{ old('nik', optional($item->suratTanah)->nik ?? $item->nik) }}"
                            placeholder="Masukkan NIK" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            value="{{ old('nama', optional($item->suratTanah)->nama ?? $item->nama) }}"
                            placeholder="Masukkan Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratTanah)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratTanah)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                            value="{{ old('tempat_lahir', optional($item->suratTanah)->tempat_lahir) }}"
                            placeholder="Masukkan Tempat Lahir" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                            value="{{ old('tanggal_lahir', optional($item->suratTanah)->tanggal_lahir) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="pekerjaan" class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control"
                            value="{{ old('pekerjaan', optional($item->suratTanah)->pekerjaan) }}"
                            placeholder="Masukkan Pekerjaan" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control" required
                            placeholder="Masukkan Alamat Lengkap">{{ old('alamat', optional($item->suratTanah)->alamat) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="luas_tanah" class="form-label">Luas Tanah</label>
                        <input type="text" name="luas_tanah" id="luas_tanah" class="form-control"
                            value="{{ old('luas_tanah', optional($item->suratTanah)->luas_tanah) }}"
                            placeholder="Contoh: 200 m²" required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_tanah" class="form-label">Letak Tanah</label>
                        <textarea name="alamat_tanah" id="alamat_tanah" rows="3" class="form-control" required
                            placeholder="Contoh: Jl. Sawah Raya RT 05 RW 02, Ds. Damai, Kec. Sejahtera">{{ old('alamat_tanah', optional($item->suratTanah)->alamat_tanah) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_penggunaan" class="form-label">Jenis Penggunaan</label>
                        <input type="text" name="jenis_penggunaan" id="jenis_penggunaan" class="form-control"
                            value="{{ old('jenis_penggunaan', optional($item->suratTanah)->jenis_penggunaan) }}"
                            placeholder="Contoh: Pertanian / Perumahan" required>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end mt-3" style="gap: 10px;">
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
