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
                <th>Alamat</th>
                <th>NIK Wali</th>
                <th>Nama Wali</th>
                <th>Jenis Kelamin Wali</th>
                <th>Tempat, Tanggal Lahir Wali</th>
                <th>Pekerjaan Wali</th>
                <th>Alamat Wali</th>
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
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->nik_wali }}</td>
                    <td>{{ $item->nama_wali }}</td>
                    <td>{{ $item->jenis_kelamin_wali }}</td>
                    <td>{{ $item->tempat_lahir_wali }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir_wali)->format('d-m-Y') }}</td>
                    <td>{{ $item->pekerjaan_wali }}</td>
                    <td>{{ $item->alamat_wali }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="15" class="text-center">Data kosong.</td>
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
