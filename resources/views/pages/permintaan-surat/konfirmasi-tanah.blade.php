@extends('layouts.app')

@section('content')
    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Konfirmasi Surat Keterangan Tanah
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.konfirmasi', ['id' => $permintaan->id]) }}" method="POST">
        @csrf

        <!-- Pengaturan Surat -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">PENGATURAN SURAT</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tanda Tangan</label>
                    <select name="tanda_tangan" class="form-control" required>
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
                    <label class="form-label">No. Surat</label>
                    <input type="text" name="no_surat" class="form-control" required placeholder="Contoh: 470/.../DS/..."
                        value="{{ old('no_surat') }}">
                    @error('no_surat')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Lampiran -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Lampiran KTP</label><br>
                    @if (optional($permintaan->suratTanah)->lampiran_ktp)
                        <a href="{{ asset('storage/' . $permintaan->suratTanah->lampiran_ktp) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-id-card me-1"></i> Lihat KTP
                        </a>
                    @else
                        <p class="text-muted">Tidak ada lampiran</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lampiran Sertifikat Tanah</label><br>
                    @if (optional($permintaan->suratTanah)->lampiran_tanah)
                        <a href="{{ asset('storage/' . $permintaan->suratTanah->lampiran_tanah) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-file-alt me-1"></i> Lihat Sertifikat Tanah
                        </a>
                    @else
                        <p class="text-muted">Tidak ada lampiran</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Surat Pengantar RT/RW</label><br>
                    @if (optional($permintaan->suratTanah)->lampiran_pengantar)
                        <a href="{{ asset('storage/' . $permintaan->suratTanah->lampiran_pengantar) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-file-alt me-1"></i> Lihat Pengantar
                        </a>
                    @else
                        <p class="text-muted">Tidak ada lampiran</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Pemohon & Informasi Tanah -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA PEMOHON</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratTanah)->nik }}"
                        readonly>

                    <label class="form-label mt-3">Nama Lengkap</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratTanah)->nama }}"
                        readonly>

                    <label class="form-label mt-3">Jenis Kelamin</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratTanah)->jenis_kelamin }}" readonly>

                    <label class="form-label mt-3">Tempat Lahir</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratTanah)->tempat_lahir }}" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control"
                        value="{{ optional($permintaan->suratTanah)->tanggal_lahir }}" readonly>

                    <label class="form-label mt-3">Pekerjaan</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratTanah)->pekerjaan }}"
                        readonly>

                    <label class="form-label mt-3">Alamat</label>
                    <textarea class="form-control" rows="3" readonly>{{ optional($permintaan->suratTanah)->alamat }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Luas Tanah</label>
                    <input type="text" class="form-control" value="{{ optional($permintaan->suratTanah)->luas_tanah }}"
                        readonly>

                    <label class="form-label mt-3">Letak Tanah</label>
                    <textarea class="form-control" rows="3" readonly>{{ optional($permintaan->suratTanah)->alamat_tanah }}</textarea>

                    <label class="form-label mt-3">Jenis Penggunaan</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratTanah)->jenis_penggunaan }}" readonly>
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
