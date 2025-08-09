@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Domisili
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Domisili">

                <!-- LAMPIRAN -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Lampiran KTP</label>
                            <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratDomisili)->lampiran_ktp)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratDomisili->lampiran_ktp) }}"
                                        target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lampiran KK</label>
                            <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratDomisili)->lampiran_kk)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratDomisili->lampiran_kk) }}"
                                        target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Surat Pengantar RT/RW</label>
                            <input type="file" name="lampiran_pengantar" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratDomisili)->lampiran_pengantar)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratDomisili->lampiran_pengantar) }}"
                                        target="_blank">Lihat</a>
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
                                    value="{{ old('nik', optional($item->suratDomisili)->nik ?? $item->nik) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratDomisili)->nama ?? $item->nama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki"
                                        {{ old('jenis_kelamin', optional($item->suratDomisili)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="Perempuan"
                                        {{ old('jenis_kelamin', optional($item->suratDomisili)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratDomisili)->tempat_lahir) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratDomisili)->tanggal_lahir) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control"
                                    value="{{ old('pekerjaan', optional($item->suratDomisili)->pekerjaan) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Status Perkawinan</label>
                                <select name="status_perkawinan" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Belum Kawin"
                                        {{ old('status_perkawinan', optional($item->suratDomisili)->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>
                                        Belum Kawin</option>
                                    <option value="Kawin"
                                        {{ old('status_perkawinan', optional($item->suratDomisili)->status_perkawinan) == 'Kawin' ? 'selected' : '' }}>
                                        Kawin</option>
                                    <option value="Cerai"
                                        {{ old('status_perkawinan', optional($item->suratDomisili)->status_perkawinan) == 'Cerai' ? 'selected' : '' }}>
                                        Cerai</option>
                                    <option value="Janda/Duda"
                                        {{ old('status_perkawinan', optional($item->suratDomisili)->status_perkawinan) == 'Janda/Duda' ? 'selected' : '' }}>
                                        Janda/Duda</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($item->suratDomisili)->alamat) }}</textarea>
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
        </div>
    </div>
@endsection
