<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Selesai</th>
                <th>No. Surat</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Agama</th>
                <th>Jenis Dokumen 1</th>
                <th>Nama di Dokumen 1</th>
                <th>Jenis Dokumen 2</th>
                <th>Nama di Dokumen 2</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($surat as $i => $item)
                <tr>
                    <td>{{ $surat->firstItem() + $i }}</td>
                    <td>{{ optional($item->permintaanSurat)?->tanggal_pengajuan ? \Carbon\Carbon::parse($item->permintaanSurat->tanggal_pengajuan)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ optional($item->suratSelesai)?->tanggal_selesai ? \Carbon\Carbon::parse($item->suratSelesai->tanggal_selesai)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ $item->suratSelesai->no_surat ?? '-' }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $item->agama }}</td>
                    <td>{{ $item->dokumen_1_jenis }}</td>
                    <td>{{ $item->dokumen_1_nama }}</td>
                    <td>{{ $item->dokumen_2_jenis }}</td>
                    <td>{{ $item->dokumen_2_nama }}</td>
                    <td style="max-width: 250px;">
                        <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $item->alamat }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="text-center">Data kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if (method_exists($surat, 'links') && $surat->lastPage() > 1)
    <div class="mt-3">
        {{ $surat->links('pagination::bootstrap-5') }}
    </div>
@endif
