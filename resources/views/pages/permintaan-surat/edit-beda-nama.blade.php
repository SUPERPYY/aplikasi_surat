@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0 text-gray-800 text-uppercase">
                <i class="fas fa-edit"></i> Ubah Surat Keterangan Beda Nama
            </h4>
        </div>

        <form action="{{ route('permintaan-surat.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="jenis_surat" value="Surat Keterangan Beda Nama">

            {{-- LAMPIRAN --}}
            <div class="card mb-4">
                <div class="card-header fw-semibold">LAMPIRAN</div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lampiran KTP</label>
                        <input type="file" name="lampiran_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if(optional($item->suratBedaNama)->lampiran_ktp)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratBedaNama->lampiran_ktp) }}" target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Surat Pengantar RT/RW</label>
                        <input type="file" name="lampiran_pengantar" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if(optional($item->suratBedaNama)->lampiran_pengantar)
                            <small class="text-muted d-block mt-1">File saat ini:
                                <a href="{{ asset('storage/' . $item->suratBedaNama->lampiran_pengantar) }}" target="_blank">Lihat</a>
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- FORM UTAMA --}}
            <div class="card mb-4">
                <div class="card-header fw-semibold">DATA PEMOHON</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" id="nik" name="nik" class="form-control"
                                    value="{{ old('nik', optional($item->suratBedaNama)->nik ?? $item->nik) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control"
                                    value="{{ old('nama', optional($item->suratBedaNama)->nama ?? $item->nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ optional($item->suratBedaNama)->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ optional($item->suratBedaNama)->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', optional($item->suratBedaNama)->tempat_lahir) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', optional($item->suratBedaNama)->tanggal_lahir) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <input type="text" id="agama" name="agama" class="form-control"
                                    value="{{ old('agama', optional($item->suratBedaNama)->agama) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($item->suratBedaNama)->alamat) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="dokumen_1_jenis" class="form-label">Perbedaan Jenis 1</label>
                                <input type="text" id="dokumen_1_jenis" name="dokumen_1_jenis" class="form-control"
                                    value="{{ old('dokumen_1_jenis', optional($item->suratBedaNama)->dokumen_1_jenis) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="dokumen_1_nama" class="form-label">Perbedaan Nama 1</label>
                                <input type="text" id="dokumen_1_nama" name="dokumen_1_nama" class="form-control"
                                    value="{{ old('dokumen_1_nama', optional($item->suratBedaNama)->dokumen_1_nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="dokumen_2_jenis" class="form-label">Perbedaan Jenis 2</label>
                                <input type="text" id="dokumen_2_jenis" name="dokumen_2_jenis" class="form-control"
                                    value="{{ old('dokumen_2_jenis', optional($item->suratBedaNama)->dokumen_2_jenis) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="dokumen_2_nama" class="form-label">Perbedaan Nama 2</label>
                                <input type="text" id="dokumen_2_nama" name="dokumen_2_nama" class="form-control"
                                    value="{{ old('dokumen_2_nama', optional($item->suratBedaNama)->dokumen_2_nama) }}" required>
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
