@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Usaha
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Usaha">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lampiran KTP</label>
                    <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratUsaha)->lampiran_ktp)
                        <small class="text-muted d-block mt-1">
                            File saat ini:
                            <a href="{{ asset('storage/' . $item->suratUsaha->lampiran_ktp) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratUsaha)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">
                            File saat ini:
                            <a href="{{ asset('storage/' . $item->suratUsaha->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- DATA PEMOHON -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA PEMOHON</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control"
                            value="{{ old('nik', optional($item->suratUsaha)->nik ?? $item->nik) }}"
                            placeholder="Masukkan NIK" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="{{ old('nama', optional($item->suratUsaha)->nama ?? $item->nama) }}"
                            placeholder="Masukkan Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratUsaha)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratUsaha)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control"
                            value="{{ old('tempat_lahir', optional($item->suratUsaha)->tempat_lahir) }}"
                            placeholder="Masukkan Tempat Lahir" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                            value="{{ old('tanggal_lahir', optional($item->suratUsaha)->tanggal_lahir) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control"
                            value="{{ old('pekerjaan', optional($item->suratUsaha)->pekerjaan) }}"
                            placeholder="Masukkan Pekerjaan" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Agama</label>
                        <input type="text" name="agama" class="form-control"
                            value="{{ old('agama', optional($item->suratUsaha)->agama) }}"
                            placeholder="Masukkan Agama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warga Negara</label>
                        <input type="text" name="warga_negara" class="form-control"
                            value="{{ old('warga_negara', optional($item->suratUsaha)->warga_negara) }}"
                            placeholder="Contoh: Indonesia" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required
                            placeholder="Masukkan Alamat">{{ old('alamat', optional($item->suratUsaha)->alamat) }}</textarea>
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
