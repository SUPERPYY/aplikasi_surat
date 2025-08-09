@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800 text-uppercase">
            <i class="fas fa-edit"></i> Ubah Surat Keterangan Penghasilan Orang Tua
        </h4>
    </div>

    <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="jenis_surat" value="Surat Keterangan Penghasilan Orang Tua">

        <!-- LAMPIRAN -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">LAMPIRAN</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lampiran KK</label>
                    <input type="file" name="lampiran_kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratPenghasilanOrtu)->lampiran_kk)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratPenghasilanOrtu->lampiran_kk) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Surat Pengantar RT/RW</label>
                    <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if(optional($item->suratPenghasilanOrtu)->lampiran_pengantar)
                        <small class="text-muted d-block mt-1">File saat ini:
                            <a href="{{ asset('storage/' . $item->suratPenghasilanOrtu->lampiran_pengantar) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <!-- DATA ANAK -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ANAK</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control"
                            value="{{ old('nik', optional($item->suratPenghasilanOrtu)->nik ?? $item->nik) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            value="{{ old('nama', optional($item->suratPenghasilanOrtu)->nama ?? $item->nama) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', optional($item->suratPenghasilanOrtu)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', optional($item->suratPenghasilanOrtu)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                            value="{{ old('tempat_lahir', optional($item->suratPenghasilanOrtu)->tempat_lahir) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                            value="{{ old('tanggal_lahir', optional($item->suratPenghasilanOrtu)->tanggal_lahir) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($item->suratPenghasilanOrtu)->alamat) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- DATA ORANG TUA -->
        <div class="card mb-4">
            <div class="card-header fw-semibold">DATA ORANG TUA</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nik_ortu" class="form-label">NIK Orang Tua</label>
                        <input type="text" name="nik_ortu" id="nik_ortu" class="form-control"
                            value="{{ old('nik_ortu', optional($item->suratPenghasilanOrtu)->nik_ortu) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_ortu" class="form-label">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" id="nama_ortu" class="form-control"
                            value="{{ old('nama_ortu', optional($item->suratPenghasilanOrtu)->nama_ortu) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin_ortu" class="form-label">Jenis Kelamin Orang Tua</label>
                        <select name="jenis_kelamin_ortu" id="jenis_kelamin_ortu" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin_ortu', optional($item->suratPenghasilanOrtu)->jenis_kelamin_ortu) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin_ortu', optional($item->suratPenghasilanOrtu)->jenis_kelamin_ortu) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tempat_lahir_ortu" class="form-label">Tempat Lahir Orang Tua</label>
                        <input type="text" name="tempat_lahir_ortu" id="tempat_lahir_ortu" class="form-control"
                            value="{{ old('tempat_lahir_ortu', optional($item->suratPenghasilanOrtu)->tempat_lahir_ortu) }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_lahir_ortu" class="form-label">Tanggal Lahir Orang Tua</label>
                        <input type="date" name="tanggal_lahir_ortu" id="tanggal_lahir_ortu" class="form-control"
                            value="{{ old('tanggal_lahir_ortu', optional($item->suratPenghasilanOrtu)->tanggal_lahir_ortu) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="pekerjaan_ortu" class="form-label">Pekerjaan Orang Tua</label>
                        <input type="text" name="pekerjaan_ortu" id="pekerjaan_ortu" class="form-control"
                            value="{{ old('pekerjaan_ortu', optional($item->suratPenghasilanOrtu)->pekerjaan_ortu) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="penghasilan" class="form-label">Penghasilan Orang Tua</label>
                        <input type="number" name="penghasilan" id="penghasilan" class="form-control"
                            value="{{ old('penghasilan', optional($item->suratPenghasilanOrtu)->penghasilan) }}" required>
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
