@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Data Penduduk</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/penduduk" method="post">
                @csrf
                @method('POST')
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik">NIK</label>
                                    <input type="number" inputmode="numeric" name="nik" id="nik"
                                        class="form-control @error('nik') is-invalid @enderror" placeholder="Masukkan NIK" value="{{ old('nik') }}">
                                    @error('nik')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        placeholder="Masukkan Nama Lengkap" value="{{ old('nama') }}">
                                    @error('nama')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                        class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                        @foreach ([
                                            (object) [
                                                "label" => "-- Pilih --",
                                                "value" => "",
                                            ],
                                            (object) [
                                                "label" => "Pria",
                                                "value" => "Pria",
                                            ],
                                            (object) [
                                                "label" => "Wanita",
                                                "value" => "Wanita",
                                            ],
                                        ] as $item)
                                        <option value="{{ $item->value }}" @selected(old('jenis_kelamin') == $item->value)>{{ $item->label }}</option>
                                        @endforeach
                                    </select>
                                    @error('jenis_kelamin')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                                        class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        placeholder="Masukkan Tempat Lahir" value="{{ old('tempat_lahir') }}">
                                    @error('tempat_lahir')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                        class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}">
                                    @error('tanggal_lahir')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="agama">Agama</label>
                                    <input type="text" name="agama" id="agama"
                                        class="form-control @error('agama') is-invalid @enderror" placeholder="Masukkan Agama" value="{{ old('agama') }}">
                                    @error('agama')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>  
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pekerjaan">Pekerjaan</label>
                                    <input type="text" name="pekerjaan" id="pekerjaan"
                                        class="form-control @error('pekerjaan') is-invalid @enderror"
                                        placeholder="Masukkan Pekerjaan" value="{{ old('pekerjaan') }}">
                                    @error('pekerjaan')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="no_hp">No HP</label>
                                    <input type="number" inputmode="numeric" name="no_hp" id="no_hp"
                                        class="form-control @error('no_hp') is-invalid @enderror" placeholder="Masukkan No HP" value="{{ old('no_hp') }}">
                                    @error('no_hp')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="status_perkawinan">Status Perkawinan</label>
                                    <select name="status_perkawinan" id="status_perkawinan"
                                        class="form-control @error('status_perkawinan') is-invalid @enderror">
                                        @foreach ([
                                            (object) [
                                                "label" => "-- Pilih --",
                                                "value" => "",
                                            ],
                                            (object) [
                                                "label" => "Belum Kawin",
                                                "value" => "Belum Kawin",
                                            ],
                                            (object) [
                                                "label" => "Kawin",
                                                "value" => "Kawin",
                                            ],
                                            (object) [
                                                "label" => "Cerai",
                                                "value" => "Cerai",
                                            ],
                                            (object) [
                                                "label" => "Janda/Duda",
                                                "value" => "Janda/Duda",
                                            ],
                                        ] as $item)
                                        <option value="{{ $item->value }}" @selected(old('status_perkawinan') == $item->value)>{{ $item->label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status_perkawinan')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="status_tinggal">Status Tinggal</label>
                                    <select name="status_tinggal" id="status_tinggal"
                                        class="form-control @error('status_tinggal') is-invalid @enderror">
                                        @foreach ([
                                            (object) [
                                                "label" => "-- Pilih --",
                                                "value" => "",
                                            ],
                                            (object) [
                                                "label" => "Tetap",
                                                "value" => "Tetap",
                                            ],
                                            (object) [
                                                "label" => "Sementara",
                                                "value" => "Sementara",
                                            ],
                                            (object) [
                                                "label" => "Pindah",
                                                "value" => "Pindah",
                                            ],
                                        ] as $item)
                                        <option value="{{ $item->value }}" @selected(old('status_tinggal') == $item->value)>{{ $item->label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status_tinggal')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea name="alamat" id="alamat" cols="30" rows="3"
                                        class="form-control @error('alamat') is-invalid @enderror" placeholder="Contoh: Jl. Singajaya, Rt. 001, Rw. 001, Ds. Panjampang Bahagia, Kec. Simpur, Kab. Hss">{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px;">
                            <a href="/penduduk" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
