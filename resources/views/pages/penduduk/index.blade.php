@extends('layouts.app')

@push('styles')
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endpush

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-fw fa-table"></i> Data Penduduk</h4>
        {{-- <a href="/penduduk/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Tambah</a> --}}
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-3 d-flex" style="gap: 10px;">
                        <!-- Tombol Tambah Data -->
                        <a href="/penduduk/create" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
                        </a>

                        <!-- Tombol Cetak -->
                        <a href="{{ route('penduduk.cetak') }}" target="_blank" class="btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-print fa-sm text-white-50"></i> Cetak
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <th>Agama</th>
                                    <th>Pekerjaan</th>
                                    <th>No HP</th>
                                    <th>Status Perkawinan</th>
                                    <th>Status Tinggal</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penduduk as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nik }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->jenis_kelamin }}</td>
                                        <td>{{ $item->tempat_lahir }},
                                            {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->translatedFormat('d-m-Y') : '-' }}
                                        </td>
                                        <td>{{ $item->agama }}</td>
                                        <td>{{ $item->pekerjaan }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->status_perkawinan }}</td>
                                        <td>{{ $item->status_tinggal }}</td>
                                        <td style="max-width: 250px;">
                                            <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; white-space: normal;"
                                                title="{{ $item->alamat }}">
                                                {{ $item->alamat }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 10px;">
                                                <!-- Tombol Edit -->
                                                <a href="/penduduk/{{ $item->id }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-pen"></i>
                                                </a>

                                                <!-- Tombol Hapus -->
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#confirmationDelete-{{ $item->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                                <!-- Tombol Lihat Akun (jika ada user_id) -->
                                                @if (!is_null($item->user_id))
                                                    <button type="button" class="btn btn-sm btn-outline-info"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#detailAccount-{{ $item->id }}">
                                                        Lihat Akun
                                                    </button>
                                                    @include('pages.penduduk.detail-account')
                                                @endif
                                            </div>
                                        </td>

                                    </tr>
                                    @include('pages.penduduk.confirmation-delete')
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- jQuery dan DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <!-- Inisialisasi DataTable -->
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                paging: true, // <- nonaktifkan pagination bawaan DataTables
                searching: true,
                info: true,
                scrollX: true,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
    </script>
@endpush
