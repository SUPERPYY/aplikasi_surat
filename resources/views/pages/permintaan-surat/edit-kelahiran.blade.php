@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Kelahiran
        </h4>
    </div>

    <div class="container">
        <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="jenis_surat" value="Surat Keterangan Kelahiran">

            {{-- Lampiran --}}
            <div class="card mb-4">
                <div class="card-header fw-semibold">LAMPIRAN</div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lampiran KK</label>
                        <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if (optional($item->suratKelahiran)->lampiran_kk)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratKelahiran->lampiran_kk) }}" target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Surat Pengantar RT/RW</label>
                        <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if (optional($item->suratKelahiran)->lampiran_pengantar)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratKelahiran->lampiran_pengantar) }}" target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Data Ibu & Ayah --}}
            <div class="card mb-4">
                <div class="card-header fw-semibold">DATA IBU & AYAH</div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Ibu --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_kk" class="form-label">NO KK</label>
                                <input type="text" name="no_kk" id="no_kk" class="form-control"
                                    value="{{ old('no_kk', optional($item->suratKelahiran)->no_kk) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK Ibu</label>
                                <input type="text" name="nik" id="nik" class="form-control"
                                    value="{{ old('nik', optional($item->suratKelahiran)->nik) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Ibu</label>
                                <input type="text" name="nama" id="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratKelahiran)->nama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratKelahiran)->tempat_lahir) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratKelahiran)->tanggal_lahir) }}" required>
                            </div>
                        </div>

                        {{-- Ayah --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nik_ayah" class="form-label">NIK Ayah</label>
                                <input type="text" name="nik_ayah" id="nik_ayah" class="form-control"
                                    value="{{ old('nik_ayah', optional($item->suratKelahiran)->nik_ayah) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                <input type="text" name="nama_ayah" id="nama_ayah" class="form-control"
                                    value="{{ old('nama_ayah', optional($item->suratKelahiran)->nama_ayah) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_lahir_ayah" class="form-label">Tempat Lahir Ayah</label>
                                <input type="text" name="tempat_lahir_ayah" id="tempat_lahir_ayah" class="form-control"
                                    value="{{ old('tempat_lahir_ayah', optional($item->suratKelahiran)->tempat_lahir_ayah) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir_ayah" class="form-label">Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahir_ayah" id="tanggal_lahir_ayah" class="form-control"
                                    value="{{ old('tanggal_lahir_ayah', optional($item->suratKelahiran)->tanggal_lahir_ayah) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3" class="form-control" required>{{ old('alamat', optional($item->suratKelahiran)->alamat) }}</textarea>
                            </div>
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
                            <div class="mb-3">
                                <label for="nama_anak" class="form-label">Nama Anak</label>
                                <input type="text" name="nama_anak" id="nama_anak" class="form-control"
                                    value="{{ old('nama_anak', optional($item->suratKelahiran)->nama_anak ?? $item->nama) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ optional($item->suratKelahiran)->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ optional($item->suratKelahiran)->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tempat_lahir_anak" class="form-label">Tempat Lahir Anak</label>
                                <input type="text" name="tempat_lahir_anak" id="tempat_lahir_anak" class="form-control"
                                    value="{{ old('tempat_lahir_anak', optional($item->suratKelahiran)->tempat_lahir_anak) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir_anak" class="form-label">Tanggal Lahir Anak</label>
                                <input type="date" name="tanggal_lahir_anak" id="tanggal_lahir_anak" class="form-control"
                                    value="{{ old('tanggal_lahir_anak', optional($item->suratKelahiran)->tanggal_lahir_anak) }}"
                                    required>
                            </div>
                        </div>
                    </div>
                </div>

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
    </div>
@endsection
