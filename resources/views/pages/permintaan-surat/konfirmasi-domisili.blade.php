@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-envelope"></i> Konfirmasi Surat Keterangan Domisili
        </h4>
    </div>

    <div class="row">
        <div class="col">
            <form action="{{ route('permintaan-surat.konfirmasi', ['id' => $permintaan->id]) }}" method="POST">
                @csrf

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
                            <input type="text" name="no_surat" id="no_surat" class="form-control"
                                value="{{ old('no_surat') }}">
                            @error('no_surat')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header fw-semibold">LAMPIRAN</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Lampiran KTP</label><br>
                                @if (optional($permintaan->suratDomisili)->lampiran_ktp)
                                    <a href="{{ asset('storage/' . optional($permintaan->suratDomisili)->lampiran_ktp) }}"
                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file-alt me-1"></i> Lihat KTP
                                    </a>
                                @else
                                    <p class="text-muted">Tidak ada lampiran</p>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Lampiran KK</label><br>
                                @if (optional($permintaan->suratDomisili)->lampiran_kk)
                                    <a href="{{ asset('storage/' . optional($permintaan->suratDomisili)->lampiran_kk) }}"
                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file-alt me-1"></i> Lihat KK
                                    </a>
                                @else
                                    <p class="text-muted">Tidak ada lampiran</p>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Surat Pengantar RT/RW</label><br>
                                @if (optional($permintaan->suratDomisili)->lampiran_pengantar)
                                    <a href="{{ asset('storage/' . optional($permintaan->suratDomisili)->lampiran_pengantar) }}"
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

                <div class="card mb-4">
                    <div class="card-header fw-semibold">DATA PEMOHON</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">NIK</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->nik }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->nama }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->jenis_kelamin }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->tempat_lahir }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->tanggal_lahir }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->pekerjaan }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status Perkawinan</label>
                                    <input type="text" class="form-control"
                                        value="{{ optional($permintaan->suratDomisili)->status_perkawinan }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea class="form-control" rows="3" readonly>{{ optional($permintaan->suratDomisili)->alamat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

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
        </div>
    </div>
@endsection
