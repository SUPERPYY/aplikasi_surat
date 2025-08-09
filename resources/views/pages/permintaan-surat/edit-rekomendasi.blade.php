@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Rekomendasi
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Rekomendasi">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lampiran KTP</label>
                    <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratRekomendasi)->lampiran_ktp)
                        <small class="text-muted d-block mt-1">
                            File saat ini:
                            <a href="{{ asset('storage/' . $item->suratRekomendasi->lampiran_ktp) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratRekomendasi)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">
                            File saat ini:
                            <a href="{{ asset('storage/' . $item->suratRekomendasi->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- INFORMASI -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA REKOMENDASI</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_alm" class="form-label">Nama Almarhum</label>
                        <input type="text" name="nama_alm" id="nama_alm" class="form-control"
                            value="{{ old('nama_alm', optional($item->suratRekomendasi)->nama_alm) }}"
                            placeholder="Masukkan Nama Almarhum" required>
                    </div>
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control"
                            value="{{ old('nik', optional($item->suratRekomendasi)->nik ?? $item->nik) }}"
                            placeholder="Masukkan NIK" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Ahli Waris</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            value="{{ old('nama', optional($item->suratRekomendasi)->nama ?? $item->nama) }}"
                            placeholder="Masukkan Nama Ahli Waris" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratRekomendasi)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratRekomendasi)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                            value="{{ old('tempat_lahir', optional($item->suratRekomendasi)->tempat_lahir) }}"
                            placeholder="Masukkan Tempat Lahir" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                            value="{{ old('tanggal_lahir', optional($item->suratRekomendasi)->tanggal_lahir) }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="bin_binti" class="form-label">BIN/BINTI</label>
                        <input type="text" name="bin_binti" id="bin_binti" class="form-control"
                            value="{{ old('bin_binti', optional($item->suratRekomendasi)->bin_binti) }}"
                            placeholder="Masukkan BIN/BINTI" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control" required
                            placeholder="Masukkan Alamat">{{ old('alamat', optional($item->suratRekomendasi)->alamat) }}</textarea>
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
