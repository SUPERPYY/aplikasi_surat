@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-fw fa-tachometer-alt"></i> Dashboard</h4>
        {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> --}}
    </div>
    <div>
        <h4 class="mb-2 text-center font-weight-bold">SELAMAT DATANG DI APLIKASI SURAT DESA</h4>
        <p class="mb-4 text-center">Silahkan pilih surat yang ingin dibuat pada menu yang tersedia</p>
        <div class="row justify-content-center">
            {{-- @foreach ($jenis_surat as $surat) --}}
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>BUAT SURAT KETERANGAN DOMISILI</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('domisili', '{{ route('permintaan-surat.domisili.create') }}')">
                            BUAT SURAT
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN TIDAK MAMPU</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('tidak_mampu', '{{ route('permintaan-surat.tidak-mampu.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN USAHA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('usaha', '{{ route('permintaan-surat.usaha.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN PENGHASILAN ORTU</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('penghasilan_ortu', '{{ route('permintaan-surat.penghasilan-ortu.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN BELUM BEKERJA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('belum_bekerja', '{{ route('permintaan-surat.belum-bekerja.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN BELUM MENIKAH</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('belum_menikah', '{{ route('permintaan-surat.belum-menikah.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN CERAI</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('cerai', '{{ route('permintaan-surat.cerai.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN JANDA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('janda', '{{ route('permintaan-surat.janda.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN DUDA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('duda', '{{ route('permintaan-surat.duda.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN PISAH</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('pisah', '{{ route('permintaan-surat.pisah.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN YATIM</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('yatim', '{{ route('permintaan-surat.yatim.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN IKUT ORANG TUA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('ikut_ortu', '{{ route('permintaan-surat.ikut-ortu.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN IZIN ORANG TUA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('izin_orang_tua', '{{ route('permintaan-surat.izin-orang-tua.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN IZIN SUAMI</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('izin_suami', '{{ route('permintaan-surat.izin-suami.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN BEDA NAMA</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('beda_nama', '{{ route('permintaan-surat.beda-nama.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN KELAHIRAN</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('kelahiran', '{{ route('permintaan-surat.kelahiran.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN KEMATIAN</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('kematian', '{{ route('permintaan-surat.kematian.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN PERWALIAN</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('perwalian', '{{ route('permintaan-surat.perwalian.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN PINDAH</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('pindah', '{{ route('permintaan-surat.pindah.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN TANAH</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('tanah', '{{ route('permintaan-surat.tanah.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN AHLI WARIS</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('ahli_waris', '{{ route('permintaan-surat.ahli-waris.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN KEHILANGAN</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('hilang', '{{ route('permintaan-surat.hilang.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <strong>SURAT KETERANGAN REKOMENDASI</strong>
                        <br><br>
                        <a href="javascript:void(0)" class="btn btn-primary btn-sm"
                            onclick="bukaModalPersyaratan('rekomendasi', '{{ route('permintaan-surat.rekomendasi.create') }}')">
                            BUAT SURAT 
                        </a>
                    </div>
                </div>
            </div>
            {{-- @endforeach --}}
        </div>
    </div>
@endsection

<!-- Modal Bootstrap 5 -->
<div class="modal fade" id="modalPersyaratan" tabindex="-1" aria-labelledby="modalPersyaratanLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalPersyaratanLabel">Persyaratan Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <ul id="listPersyaratan" class="mb-0"></ul>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#" id="btnLanjutSurat" class="btn btn-primary">Lanjut</a>
            </div>

        </div>
    </div>
</div>

<!-- Gunakan Versi Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/data-persyaratan.js') }}"></script>

<script>
    function bukaModalPersyaratan(jenis, route) {
        const list = document.getElementById("listPersyaratan");
        list.innerHTML = "";

        // if (typeof dataPersyaratan === 'undefined' || !dataPersyaratan[jenis]) {
        //     alert("Data persyaratan tidak ditemukan untuk: " + jenis);
        //     return;
        // }

        dataPersyaratan[jenis].syarat.forEach(syarat => {
            const li = document.createElement("li");
            li.textContent = syarat;
            list.appendChild(li);
        });

        document.getElementById("modalPersyaratanLabel").innerText = "Persyaratan " + dataPersyaratan[jenis].nama;
        document.getElementById("btnLanjutSurat").href = route;

        const modalEl = document.getElementById('modalPersyaratan');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }
</script>
