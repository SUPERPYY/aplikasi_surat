@extends('layouts.app')

@section('content')
    @php
        $routes = [
            'domisili' => 'Surat Keterangan Domisili',
            'tidak-mampu' => 'Surat Keterangan Tidak Mampu',
            'usaha' => 'Surat Keterangan Usaha',
            'penghasilan-ortu' => 'Surat Keterangan Penghasilan Orang Tua',
            'belum-bekerja' => 'Surat Keterangan Belum Bekerja',
            'belum-menikah' => 'Surat Keterangan Belum Menikah',
            'cerai' => 'Surat Keterangan Cerai',
            'janda' => 'Surat Keterangan Janda',
            'duda' => 'Surat Keterangan Duda',
            'pisah' => 'Surat Keterangan Pisah',
            'yatim' => 'Surat Keterangan Yatim',
            'ikut-ortu' => 'Surat Keterangan Ikut Orang Tua',
            'izin-orang-tua' => 'Surat Keterangan Izin Orang Tua',
            'izin-suami' => 'Surat Keterangan Izin Suami',
            'beda-nama' => 'Surat Keterangan Beda Nama',
            'kelahiran' => 'Surat Keterangan Kelahiran',
            'kematian' => 'Surat Keterangan Kematian',
            'perwalian' => 'Surat Keterangan Perwalian',
            'pindah' => 'Surat Keterangan Pindah',
            'tanah' => 'Surat Keterangan Tanah',
            'ahli-waris' => 'Surat Keterangan Ahli Waris',
            'hilang' => 'Surat Keterangan Hilang',
            'rekomendasi' => 'Surat Keterangan Rekomendasi',
        ];

        $firstItem = $data->first();
    @endphp
    <div class="container">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-envelope"></i> Daftar Surat Selesai</h4>
        </div>

        <div class="card shadow">
            <div class="card-body">
                {{-- Baris Atas: Filter, Cetak, dan Pencarian --}}
                <div class="d-flex align-items-end justify-content-between flex-wrap mb-3" style="gap: 10px;">
                    {{-- Kiri: Filter, Reset, Cetak --}}
                    <div class="d-flex align-items-end flex-wrap" style="gap: 10px;">
                        {{-- Tahun --}}
                        {{-- <select id="filter_year" class="form-control form-control-sm" style="width: 150px;">
                            <option value="">Semua Tahun</option>
                            @for ($year = now()->year; $year >= 2015; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select> --}}

                        {{-- Filter --}}
                        {{-- <button id="filter" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button> --}}

                        {{-- Reset --}}
                        {{-- <button id="reset" class="btn btn-sm btn-warning">
                            <i class="fas fa-sync-alt"></i> Reset
                        </button> --}}

                        {{-- Cetak --}}
                        {{-- @if ($firstItem && isset($routes[$firstItem->jenis_surat]))
                            <form id="cetak-form" method="GET"
                                action="{{ route('surat-selesai.cetak.' . $firstItem->jenis_surat, $firstItem->id) }}"
                                target="_blank">
                                <input type="hidden" name="search" id="cetak-search">
                                <input type="hidden" name="year" id="cetak-year">
                                <button type="submit" class="btn btn-sm btn-secondary shadow-sm">
                                    <i class="fas fa-print fa-sm text-white-50"></i> Cetak Data
                                </button>
                            </form>
                        @endif --}}
                    </div>

                    {{-- Kanan: Input Pencarian --}}
                    <div>
                        <input type="text" id="search" name="search" class="form-control form-control-sm"
                            placeholder="Cari nama, NIK, atau No. Surat..." style="width: 250px;">
                    </div>
                </div>

                <div id="table-container">
                    @include('pages.surat-selesai.index-table', ['data' => $data])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function loadFilteredData() {
            let search = $('#search').val();
            let year = $('#filter_year').val();

            $('#cetak-search').val(search);
            $('#cetak-year').val(year);

            $.ajax({
                url: "{{ route('surat-selesai.index') }}",
                type: "GET",
                data: {
                    search: search,
                    year: year
                },
                success: function(response) {
                    $('#table-container').html(response);
                },
                error: function() {
                    alert("Gagal memuat data");
                }
            });
        }

        $('#filter').on('click', loadFilteredData);
        $('#search').on('keyup', loadFilteredData);
        $('#reset').on('click', function() {
            $('#search').val('');
            $('#filter_year').val('');
            loadFilteredData();
        });
    </script>
@endpush