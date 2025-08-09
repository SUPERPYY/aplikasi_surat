@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-envelope-open-text"></i> Daftar Permintaan Surat</h4>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow">
            <div class="card-body">
                {{-- Tombol hanya untuk user --}}
                @if (auth()->user()->role === 'Warga' || auth()->user()->role_id == 2)
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-success shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#modalPersyaratan">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Buat Permintaan
                        </button>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Pengajuan</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Surat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $i => $item)
                                <tr>
                                    <td>{{ $data->firstItem() + $i }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d F Y') }}
                                    </td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jenis_surat }}</td>
                                    <td>
                                        <span
                                            class="badge
                                            @if ($item->status == 'diajukan') bg-warning text-light
                                            @elseif ($item->status == 'ditolak') bg-danger text-light
                                            @else bg-success @endif">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if (auth()->user()->role === 'Warga' || auth()->user()->role_id == 2)
                                            @if (in_array($item->status, ['diajukan', 'ditolak']))
                                                <div class="d-flex align-items-center" style="gap: 10px;">
                                                    <a href="{{ route('permintaan-surat.edit', $item->id) }}"
                                                        class="btn btn-sm btn-warning" title="Edit Surat">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger" title="Hapus Surat"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmDelete-{{ $item->id }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>

                                                {{-- Modal Konfirmasi Hapus --}}
                                                <div class="modal fade" id="confirmDelete-{{ $item->id }}"
                                                    tabindex="-1" aria-labelledby="modalLabel-{{ $item->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <form action="{{ route('permintaan-surat.destroy', $item->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')

                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="modalLabel-{{ $item->id }}">Konfirmasi
                                                                        Hapus</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    Apakah Anda yakin ingin menghapus permintaan surat ini?
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-danger">Ya,
                                                                        Hapus</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        @elseif (auth()->user()->role === 'Perangkat Desa' || auth()->user()->role_id == 1)
                                            @if ($item->status === 'diajukan')
                                                @php
                                                    $jenisSuratMap = [
                                                        'Surat Keterangan Domisili' => 'domisili',
                                                        'Surat Keterangan Tidak Mampu' => 'tidak-mampu',
                                                        'Surat Keterangan Usaha' => 'usaha',
                                                        'Surat Keterangan Penghasilan Orang Tua' => 'penghasilan-ortu',
                                                        'Surat Keterangan Belum Bekerja' => 'belum-bekerja',
                                                        'Surat Keterangan Belum Menikah' => 'belum-menikah',
                                                        'Surat Keterangan Cerai' => 'cerai',
                                                        'Surat Keterangan Janda' => 'janda',
                                                        'Surat Keterangan Duda' => 'duda',
                                                        'Surat Keterangan Pisah' => 'pisah',
                                                        'Surat Keterangan Yatim' => 'yatim',
                                                        'Surat Keterangan Ikut Orang Tua' => 'ikut-ortu',
                                                        'Surat Keterangan Izin Orang Tua' => 'izin-orang-tua',
                                                        'Surat Keterangan Izin Suami' => 'izin-suami',
                                                        'Surat Keterangan Beda Nama' => 'beda-nama',
                                                        'Surat Keterangan Kelahiran' => 'kelahiran',
                                                        'Surat Keterangan Kematian' => 'kematian',
                                                        'Surat Keterangan Perwalian' => 'perwalian',
                                                        'Surat Keterangan Pindah' => 'pindah',
                                                        'Surat Keterangan Tanah' => 'tanah',
                                                        'Surat Keterangan Ahli Waris' => 'ahli-waris',
                                                        'Surat Keterangan Hilang' => 'hilang',
                                                        'Surat Keterangan Rekomendasi' => 'rekomendasi',
                                                    ];
                                                    $jenis = $jenisSuratMap[$item->jenis_surat] ?? null;
                                                @endphp
                                                @if ($jenis)
                                                    <a href="{{ route('permintaan-surat.konfirmasi.form', ['id' => $item->id, 'jenis' => $jenis]) }}"
                                                        class="btn btn-sm btn-success">
                                                        Konfirmasi
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            @else
                                                <span class="text-success"><i class="fas fa-check-circle"></i>
                                                    Selesai</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Data kosong.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($data->lastPage() > 1)
                <div class="card-footer">
                    {{ $data->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

<!-- Modal Persyaratan Dinamis -->
<div class="modal fade" id="modalPersyaratan" tabindex="-1" aria-labelledby="modalPersyaratanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Persyaratan Berdasarkan Jenis Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="jenisSurat" class="form-label">Pilih Jenis Surat</label>
                    <select id="jenisSurat" class="form-select" onchange="tampilkanPersyaratan()">
                        <option value="">-- Pilih Surat --</option>
                        <option value="domisili">Surat Keterangan Domisili</option>
                        <option value="tidak_mampu">Surat Keterangan Tidak Mampu</option>
                        <option value="usaha">Surat Keterangan Usaha</option>
                        <option value="penghasilan_ortu">Surat Keterangan Penghasilan Orang Tua</option>
                        <option value="belum_bekerja">Surat Keterangan Belum Bekerja</option>
                        <option value="belum_menikah">Surat Keterangan Belum Menikah</option>
                        <option value="cerai">Surat Keterangan Cerai</option>
                        <option value="janda">Surat Keterangan Janda</option>
                        <option value="duda">Surat Keterangan Duda</option>
                        <option value="pisah">Surat Keterangan Pisah</option>
                        <option value="yatim">Surat Keterangan Yatim</option>
                        <option value="ikut_ortu">Surat Keterangan Ikut Orang Tua</option>
                        <option value="izin_orang_tua">Surat Keterangan Izin Orang Tua</option>
                        <option value="izin_suami">Surat Keterangan Izin Suami</option>
                        <option value="beda_nama">Surat Keterangan Beda Nama</option>
                        <option value="kelahiran">Surat Keterangan Kelahiran</option>
                        <option value="kematian">Surat Keterangan Kematian</option>
                        <option value="perwalian">Surat Keterangan Perwalian</option>
                        <option value="pindah">Surat Keterangan Pindah</option>
                        <option value="tanah">Surat Keterangan Tanah</option>
                        <option value="ahli_waris">Surat Keterangan Ahli Waris</option>
                        <option value="hilang">Surat Keterangan Hilang</option>
                        <option value="rekomendasi">Surat Keterangan Rekomendasi</option>
                    </select>
                </div>

                <div id="persyaratanContainer" style="display: none;">
                    <h6>Persyaratan:</h6>
                    <ul id="daftarPersyaratan"></ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a id="btnLanjut" href="#" class="btn btn-primary disabled">Lanjut</a>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/data-persyaratan.js') }}"></script>
<script>
    const routeMap = {
        domisili: "{{ route('permintaan-surat.domisili.create') }}",
        tidak_mampu: "{{ route('permintaan-surat.tidak-mampu.create') }}",
        usaha: "{{ route('permintaan-surat.usaha.create') }}",
        penghasilan_ortu: "{{ route('permintaan-surat.penghasilan-ortu.create') }}",
        belum_bekerja: "{{ route('permintaan-surat.belum-bekerja.create') }}",
        belum_menikah: "{{ route('permintaan-surat.belum-menikah.create') }}",
        cerai: "{{ route('permintaan-surat.cerai.create') }}",
        janda: "{{ route('permintaan-surat.janda.create') }}",
        duda: "{{ route('permintaan-surat.duda.create') }}",
        pisah: "{{ route('permintaan-surat.pisah.create') }}",
        yatim: "{{ route('permintaan-surat.yatim.create') }}",
        ikut_ortu: "{{ route('permintaan-surat.ikut-ortu.create') }}",
        izin_orang_tua: "{{ route('permintaan-surat.izin-orang-tua.create') }}",
        izin_suami: "{{ route('permintaan-surat.izin-suami.create') }}",
        beda_nama: "{{ route('permintaan-surat.beda-nama.create') }}",
        kelahiran: "{{ route('permintaan-surat.kelahiran.create') }}",
        kematian: "{{ route('permintaan-surat.kematian.create') }}",
        perwalian: "{{ route('permintaan-surat.perwalian.create') }}",
        pindah: "{{ route('permintaan-surat.pindah.create') }}",
        tanah: "{{ route('permintaan-surat.tanah.create') }}",
        ahli_waris: "{{ route('permintaan-surat.ahli-waris.create') }}",
        hilang: "{{ route('permintaan-surat.hilang.create') }}",
        rekomendasi: "{{ route('permintaan-surat.rekomendasi.create') }}"
    };
</script>
<script src="{{ asset('js/modal-handler.js') }}"></script>
