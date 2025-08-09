@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Konfirmasi Surat Keterangan Penghasilan Orang Tua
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
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lampiran KK</label><br>
                    @if (optional($permintaan->suratPenghasilanOrtu)->lampiran_kk)
                        <a href="{{ asset('storage/' . $permintaan->suratPenghasilanOrtu->lampiran_kk) }}"
                            target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-id-card me-1"></i> Lihat KK
                        </a>
                    @else
                        <p class="text-muted">Tidak ada lampiran</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Surat Pengantar RT/RW</label><br>
                    @if (optional($permintaan->suratPenghasilanOrtu)->lampiran_pengantar)
                        <a href="{{ asset('storage/' . $permintaan->suratPenghasilanOrtu->lampiran_pengantar) }}"
                            target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-file-alt me-1"></i> Lihat Pengantar
                        </a>
                    @else
                        <p class="text-muted">Tidak ada lampiran</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Anak -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ANAK</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->nik }}" readonly>

                    <label class="form-label mt-3">Nama Lengkap</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->nama }}" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->jenis_kelamin }}" readonly>

                    <label class="form-label mt-3">Tempat Lahir</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->tempat_lahir }}" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->tanggal_lahir }}" readonly>

                    <label class="form-label mt-3">Alamat</label>
                    <textarea class="form-control" rows="3" readonly>{{ optional($permintaan->suratPenghasilanOrtu)->alamat }}</textarea>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ORANG TUA</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK Orang Tua</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->nik_ortu }}" readonly>

                    <label class="form-label mt-3">Nama Orang Tua</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->nama_ortu }}" readonly>

                    <label class="form-label mt-3">Jenis Kelamin</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->jenis_kelamin_ortu }}" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->tempat_lahir_ortu }}" readonly>

                    <label class="form-label mt-3">Tanggal Lahir</label>
                    <input type="date" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->tanggal_lahir_ortu }}" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->pekerjaan_ortu }}" readonly>

                    <label class="form-label mt-3">Penghasilan (Rp)</label>
                    <input type="number" class="form-control"
                        value="{{ optional($permintaan->suratPenghasilanOrtu)->penghasilan }}" readonly>
                </div>
            </div>

            <!-- Tombol Aksi -->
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
