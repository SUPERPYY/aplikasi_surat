@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Ikut Orang Tua
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Ikut Orang Tua">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lampiran KK</label>
                    <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if (optional($item->suratIkutOrtu)->lampiran_kk)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratIkutOrtu->lampiran_kk) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if (optional($item->suratIkutOrtu)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratIkutOrtu->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- DATA ANAK -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ANAK</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control"
                        value="{{ old('nik', optional($item->suratIkutOrtu)->nik ?? $item->nik) }}" required>

                    <label class="form-label mt-3">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control"
                        value="{{ old('nama', optional($item->suratIkutOrtu)->nama ?? $item->nama) }}" required>

                    <label class="form-label mt-3">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratIkutOrtu)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratIkutOrtu)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control"
                        value="{{ old('tempat_lahir', optional($item->suratIkutOrtu)->tempat_lahir) }}" required>

                    <label class="form-label mt-3">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                        value="{{ old('tanggal_lahir', optional($item->suratIkutOrtu)->tanggal_lahir) }}" required>

                    <label class="form-label mt-3">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($item->suratIkutOrtu)->alamat) }}</textarea>
                </div>
            </div>
        </div>

        <!-- DATA ORANG TUA -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ORANG TUA</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">No KK</label>
                    <input type="text" name="no_kk" class="form-control"
                        value="{{ old('no_kk', optional($item->suratIkutOrtu)->no_kk) }}" required>

                    <label class="form-label mt-3">NIK Orang Tua</label>
                    <input type="text" name="nik_ortu" class="form-control"
                        value="{{ old('nik_ortu', optional($item->suratIkutOrtu)->nik_ortu) }}" required>

                    <label class="form-label mt-3">Nama Orang Tua</label>
                    <input type="text" name="nama_ortu" class="form-control"
                        value="{{ old('nama_ortu', optional($item->suratIkutOrtu)->nama_ortu) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin Orang Tua</label>
                    <select name="jenis_kelamin_ortu" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin_ortu', optional($item->suratIkutOrtu)->jenis_kelamin_ortu) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin_ortu', optional($item->suratIkutOrtu)->jenis_kelamin_ortu) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>

                    <label class="form-label mt-3">Tempat Lahir Orang Tua</label>
                    <input type="text" name="tempat_lahir_ortu" class="form-control"
                        value="{{ old('tempat_lahir_ortu', optional($item->suratIkutOrtu)->tempat_lahir_ortu) }}" required>

                    <label class="form-label mt-3">Tanggal Lahir Orang Tua</label>
                    <input type="date" name="tanggal_lahir_ortu" class="form-control"
                        value="{{ old('tanggal_lahir_ortu', optional($item->suratIkutOrtu)->tanggal_lahir_ortu) }}" required>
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
