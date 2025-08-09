<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Tanggal Selesai</th>
                <th>No. Surat</th>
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
                    <td>
                        {{ optional($item->suratSelesai)->tanggal_selesai
                            ? \Carbon\Carbon::parse($item->suratSelesai->tanggal_selesai)->translatedFormat('d F Y')
                            : '-' }}
                    </td>
                    <td>{{ optional($item->suratSelesai)->no_surat ?? '-' }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis_surat }}</td>
                    <td>
                        <span
                            class="badge {{ optional($item->suratSelesai)->status == 'diajukan' ? 'bg-warning text-light' : 'bg-success text-light' }}">
                            {{ ucfirst(optional($item->suratSelesai)->status ?? '-') }}
                        </span>
                    </td>
                    <td>
                        @php
                            $routeCetakMap = [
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

                            $routeSlug = $routeCetakMap[$item->jenis_surat] ?? null;
                        @endphp

                        @if ($routeSlug && Route::has('surat-selesai.cetak.' . $routeSlug))
                            <a href="{{ route('surat-selesai.cetak.' . $routeSlug, $item->id) }}" target="_blank"
                                class="btn btn-sm btn-success" title="Cetak Surat">
                                <i class="fas fa-print"></i>
                            </a>
                        @else
                            <span class="text-muted">Belum tersedia</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Data kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (method_exists($data, 'links') && $data->lastPage() > 1)
    <div class="mt-3">
        {{ $data->links('pagination::bootstrap-5') }}
    </div>
@endif
