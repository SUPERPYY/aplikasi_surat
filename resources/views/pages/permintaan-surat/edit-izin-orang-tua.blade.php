@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0 text-gray-800 text-uppercase">
                <i class="fas fa-edit"></i> Ubah Surat Keterangan Izin Orang Tua
            </h4>
        </div>

        <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="jenis_surat" value="Surat Keterangan Izin Orang Tua">

            <!-- LAMPIRAN -->
            <div class="card mb-4">
                <div class="card-header fw-semibold">LAMPIRAN</div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Lampiran KTP</label>
                        <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if (optional($item->suratIzinOrangTua)->lampiran_ktp)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratIzinOrangTua->lampiran_ktp) }}"
                                    target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lampiran KK</label>
                        <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if (optional($item->suratIzinOrangTua)->lampiran_kk)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratIzinOrangTua->lampiran_kk) }}"
                                    target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Surat Pengantar RT/RW</label>
                        <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if (optional($item->suratIzinOrangTua)->lampiran_pengantar)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratIzinOrangTua->lampiran_pengantar) }}"
                                    target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Data Pemohon --}}
            <div class="card mb-4">
                <div class="card-header fw-semibold">DATA ANAK</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" id="nik" name="nik" class="form-control"
                                    value="{{ old('nik', optional($item->suratIzinOrangTua)->nik ?? $item->nik) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratIzinOrangTua)->nama ?? $item->nama) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki"
                                        {{ optional($item->suratIzinOrangTua)->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="Perempuan"
                                        {{ optional($item->suratIzinOrangTua)->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratIzinOrangTua)->tempat_lahir) }}"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratIzinOrangTua)->tanggal_lahir) }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <input type="text" id="agama" name="agama" class="form-control"
                                    value="{{ old('agama', optional($item->suratIzinOrangTua)->agama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="3" class="form-control" required>{{ old('alamat', optional($item->suratIzinOrangTua)->alamat) }}</textarea>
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
