@extends('layouts.app')

@section('content')
    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Konfirmasi Surat Keterangan Ahli Waris
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.konfirmasi', ['id' => $permintaan->id]) }}" method="POST">
        @csrf

        <!-- Pengaturan Surat -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">PENGATURAN SURAT</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label for="tanda_tangan" class="form-label">Tanda Tangan</label>
                    <select name="tanda_tangan" id="tanda_tangan" class="form-control">
                        <option value="">-- Pilih Tanda Tangan --</option>
                        <option value="MUHAMMAD SYA’RAWI"
                            {{ old('tanda_tangan') == 'MUHAMMAD SYA’RAWI' ? 'selected' : '' }}>
                            MUHAMMAD SYA’RAWI (Kepala Desa)
                        </option>
                        <option value="Nama Sekretaris Desa"
                            {{ old('tanda_tangan') == 'Nama Sekretaris Desa' ? 'selected' : '' }}>
                            Nama Sekretaris Desa
                        </option>
                        <option value="Nama Perangkat Desa"
                            {{ old('tanda_tangan') == 'Nama Perangkat Desa' ? 'selected' : '' }}>
                            Nama Perangkat Desa
                        </option>
                    </select>
                    @error('tanda_tangan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="no_surat" class="form-label">No. Surat</label>
                    <input type="text" name="no_surat" id="no_surat" class="form-control" value="{{ old('no_surat') }}">
                    @error('no_surat')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Lampiran -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Lampiran KTP</label><br>
                        @if (optional($permintaan->suratAhliWaris)->lampiran_ktp)
                            <a href="{{ asset('storage/' . optional($permintaan->suratAhliWaris)->lampiran_ktp) }}"
                                target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-alt me-1"></i> Lihat KTP
                            </a>
                        @else
                            <p class="text-muted">Tidak ada lampiran</p>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Lampiran KK</label><br>
                        @if (optional($permintaan->suratAhliWaris)->lampiran_kk)
                            <a href="{{ asset('storage/' . optional($permintaan->suratAhliWaris)->lampiran_kk) }}"
                                target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-alt me-1"></i> Lihat KK
                            </a>
                        @else
                            <p class="text-muted">Tidak ada lampiran</p>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Surat Pengantar RT/RW</label><br>
                        @if (optional($permintaan->suratAhliWaris)->lampiran_pengantar)
                            <a href="{{ asset('storage/' . optional($permintaan->suratAhliWaris)->lampiran_pengantar) }}"
                                target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-alt me-1"></i> Lihat Pengantar
                            </a>
                        @else
                            <p class="text-muted">Tidak ada lampiran</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Ahli Waris -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA AHLI WARIS</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->nik }}" readonly>

                    <label class="form-label mt-3">Nama Lengkap</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->nama }}" readonly>

                    <label class="form-label mt-3">Jenis Kelamin</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->jenis_kelamin }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->tempat_lahir }}" readonly>

                    <label class="form-label mt-3">Tanggal Lahir</label>
                    <input type="date" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->tanggal_lahir }}" readonly>

                    <label class="form-label mt-3">Agama</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->agama }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" rows="4" readonly>{{ optional($permintaan->suratAhliWaris)->alamat }}</textarea>
                </div>
            </div>
        </div>

        <!-- Data Almarhum -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ALMARHUM</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK Almarhum</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->nik_alm }}" readonly>

                    <label class="form-label mt-3">Nama Almarhum</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->nama_alm }}" readonly>

                    <label class="form-label mt-3">Jenis Kelamin Almarhum</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->jenis_kelamin_alm }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir Almarhum</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->tempat_lahir_alm }}" readonly>

                    <label class="form-label mt-3">Tanggal Lahir Almarhum</label>
                    <input type="date" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->tanggal_lahir_alm }}" readonly>

                    <label class="form-label mt-3">Agama Almarhum</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratAhliWaris)->agama_alm }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alamat Almarhum</label>
                    <textarea class="form-control" rows="4" readonly>{{ optional($permintaan->suratAhliWaris)->alamat_alm }}</textarea>
                </div>
            </div>

            <!-- Tombol -->
            <div class="card-footer d-flex justify-content-end" style="gap: 10px;">
                <a href="{{ route('permintaan-surat.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
                <button type="submit" name="action" value="reject" class="btn btn-danger">
                    <i class="fas fa-times-circle me-1"></i> Tolak
                </button>
                <button type="submit" name="action" value="confirm" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-1"></i> Konfirmasi
                </button>
            </div>
        </div>
    </form>
@endsection
