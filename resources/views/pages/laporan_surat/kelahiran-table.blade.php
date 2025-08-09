<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Selesai</th>
                <th>No. Surat</th>
                <th>No KK</th>
                <th>NIK Ibu</th>
                <th>Nama Ibu</th>
                <th>Tempat, Tanggal Lahir Ibu</th>
                <th>NIK Ayah</th>
                <th>Nama Ayah</th>
                <th>Tempat, Tanggal Lahir Ayah</th>
                <th>Nama Anak</th>
                <th>Jenis Kelamin</th>
                <th>Tempat, Tanggal Lahir Anak</th>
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
                    <td>{{ $item->no_kk }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $item->nik_ayah }}</td>
                    <td>{{ $item->nama_ayah }}</td>
                    <td>{{ $item->tempat_lahir_ayah }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir_ayah)->format('d-m-Y') }}</td>
                    <td>{{ $item->nama_anak }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->tempat_lahir_anak }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir_anak)->format('d-m-Y') }}</td>
                    <td>{{ $item->alamat }}</td>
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
