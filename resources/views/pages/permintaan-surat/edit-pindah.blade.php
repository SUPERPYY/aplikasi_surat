@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Pindah
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Pindah">

                <!-- LAMPIRAN -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Lampiran KTP</label>
                            <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratPindah)->lampiran_ktp)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratPindah->lampiran_ktp) }}" target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lampiran KK</label>
                            <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratPindah)->lampiran_kk)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratPindah->lampiran_kk) }}" target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Surat Pengantar RT/RW</label>
                            <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratPindah)->lampiran_pengantar)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratPindah->lampiran_pengantar) }}" target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- INFORMASI PRIBADI -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA PEMOHON</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control"
                                    value="{{ old('nik', optional($item->suratPindah)->nik ?? $item->nik) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratPindah)->nama ?? $item->nama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratPindah)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratPindah)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratPindah)->tempat_lahir) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratPindah)->tanggal_lahir) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Agama</label>
                                <input type="text" name="agama" class="form-control"
                                    value="{{ old('agama', optional($item->suratPindah)->agama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control"
                                    value="{{ old('pekerjaan', optional($item->suratPindah)->pekerjaan) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Perkawinan</label>
                                <select name="status_perkawinan" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Belum Kawin" {{ old('status_perkawinan', optional($item->suratPindah)->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                    <option value="Kawin" {{ old('status_perkawinan', optional($item->suratPindah)->status_perkawinan) == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                    <option value="Cerai" {{ old('status_perkawinan', optional($item->suratPindah)->status_perkawinan) == 'Cerai' ? 'selected' : '' }}>Cerai</option>
                                    <option value="Janda/Duda" {{ old('status_perkawinan', optional($item->suratPindah)->status_perkawinan) == 'Janda/Duda' ? 'selected' : '' }}>Janda/Duda</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kewarganegaraan</label>
                                <input type="text" name="kewarganegaraan" class="form-control"
                                    value="{{ old('kewarganegaraan', optional($item->suratPindah)->kewarganegaraan) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Asal</label>
                                <textarea name="alamat_asal" rows="3" class="form-control" required>{{ old('alamat_asal', optional($item->suratPindah)->alamat_asal) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Tujuan</label>
                                <textarea name="alamat_tujuan" rows="3" class="form-control" required>{{ old('alamat_tujuan', optional($item->suratPindah)->alamat_tujuan) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pindah</label>
                                <input type="date" name="tanggal_pindah" class="form-control"
                                    value="{{ old('tanggal_pindah', optional($item->suratPindah)->tanggal_pindah) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alasan Pindah</label>
                                <input type="text" name="alasan_pindah" class="form-control"
                                    value="{{ old('alasan_pindah', optional($item->suratPindah)->alasan_pindah) }}" required>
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
