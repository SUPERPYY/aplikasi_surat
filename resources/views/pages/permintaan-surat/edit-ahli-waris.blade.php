@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Ahli Waris
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="jenis_surat" value="Surat Keterangan Ahli Waris">

                <!-- LAMPIRAN -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Lampiran KTP</label>
                            <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratAhliWaris)->lampiran_ktp)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratAhliWaris->lampiran_ktp) }}" target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Surat Pengantar RT/RW</label>
                            <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (optional($item->suratAhliWaris)->lampiran_pengantar)
                                <small class="text-muted d-block mt-1">File saat ini:
                                    <a href="{{ asset('storage/' . $item->suratAhliWaris->lampiran_pengantar) }}" target="_blank">Lihat</a>
                                </small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- DATA AHLI WARIS -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA AHLI WARIS</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control"
                                    value="{{ old('nik', optional($item->suratAhliWaris)->nik ?? $item->nik) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratAhliWaris)->nama ?? $item->nama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratAhliWaris)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratAhliWaris)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratAhliWaris)->tempat_lahir) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratAhliWaris)->tanggal_lahir) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Agama</label>
                                <input type="text" name="agama" class="form-control"
                                    value="{{ old('agama', optional($item->suratAhliWaris)->agama) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($item->suratAhliWaris)->alamat) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DATA ALMARHUM -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA ALMARHUM</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK Almarhum</label>
                                <input type="text" name="nik_alm" class="form-control"
                                    value="{{ old('nik_alm', optional($item->suratAhliWaris)->nik_alm) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Almarhum</label>
                                <input type="text" name="nama_alm" class="form-control"
                                    value="{{ old('nama_alm', optional($item->suratAhliWaris)->nama_alm) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin Almarhum</label>
                                <select name="jenis_kelamin_alm" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin_alm', optional($item->suratAhliWaris)->jenis_kelamin_alm) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin_alm', optional($item->suratAhliWaris)->jenis_kelamin_alm) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir Almarhum</label>
                                <input type="text" name="tempat_lahir_alm" class="form-control"
                                    value="{{ old('tempat_lahir_alm', optional($item->suratAhliWaris)->tempat_lahir_alm) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir Almarhum</label>
                                <input type="date" name="tanggal_lahir_alm" class="form-control"
                                    value="{{ old('tanggal_lahir_alm', optional($item->suratAhliWaris)->tanggal_lahir_alm) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Agama Almarhum</label>
                                <input type="text" name="agama_alm" class="form-control"
                                    value="{{ old('agama_alm', optional($item->suratAhliWaris)->agama_alm) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Almarhum</label>
                                <textarea name="alamat_alm" class="form-control" rows="3" required>{{ old('alamat_alm', optional($item->suratAhliWaris)->alamat_alm) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tombol -->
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
    </div>
@endsection
