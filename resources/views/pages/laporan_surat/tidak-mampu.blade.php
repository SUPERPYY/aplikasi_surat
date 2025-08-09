@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="h4 mb-0 text-gray-800">
                <i class="fas fa-file-alt"></i> Laporan Surat Keterangan Tidak Mampu
            </h4>
        </div>

        <div class="card shadow">
            <div class="card-body">
                {{-- Baris Atas: Filter, Cetak, dan Pencarian --}}
                <div class="d-flex align-items-end justify-content-between flex-wrap mb-3" style="gap: 10px;">
                    {{-- Kiri: Filter, Reset, Cetak --}}
                    <div class="d-flex align-items-end flex-wrap" style="gap: 10px;">
                        {{-- Tahun --}}
                        <select id="filter_year" class="form-control form-control-sm" style="width: 150px;">
                            <option value="">Semua Tahun</option>
                            @for ($year = now()->year; $year >= 2015; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>

                        {{-- Filter --}}
                        <button id="filter" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>

                        {{-- Reset --}}
                        <button id="reset" class="btn btn-sm btn-warning">
                            <i class="fas fa-sync-alt"></i> Reset
                        </button>

                        {{-- Cetak --}}
                        <form id="cetak-form" method="GET" action="{{ route('laporan-surat.tidak-mampu.cetak') }}"
                            target="_blank">
                            <input type="hidden" name="search" id="cetak-search">
                            <input type="hidden" name="year" id="cetak-year">
                            <button type="submit" class="btn btn-sm btn-secondary shadow-sm">
                                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Data
                            </button>
                        </form>
                    </div>

                    {{-- Kanan: Input Pencarian --}}
                    <div>
                        <input type="text" id="search" class="form-control form-control-sm"
                            placeholder="Cari nama, NIK, atau No. Surat..." style="width: 250px;">
                    </div>
                </div>

                {{-- Tabel --}}
                <div id="table-data">
                    @include('pages.laporan_surat.tidak-mampu-table', ['surat' => $surat])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function loadFilteredData() {
            let search = $('#search').val();
            let year = $('#filter_year').val();

            // Simpan nilai untuk tombol Cetak
            $('#cetak-search').val(search);
            $('#cetak-year').val(year);

            $.ajax({
                url: "{{ route('laporan-surat.tidak-mampu') }}",
                type: "GET",
                data: {
                    search: search,
                    year: year
                },
                success: function(data) {
                    $('#table-data').html(data);
                },
                error: function() {
                    console.log("Gagal memuat data");
                }
            });
        }

        $('#filter').on('click', function() {
            loadFilteredData();
        });

        $('#search').on('keyup', function() {
            loadFilteredData();
        });

        $('#reset').on('click', function() {
            $('#search').val('');
            $('#filter_year').val('');
            loadFilteredData();
        });
    </script>
@endpush
