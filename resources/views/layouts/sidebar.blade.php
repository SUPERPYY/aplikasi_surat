@php
    $menus = [
        1 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Data Penduduk',
                'path' => 'penduduk',
                'icon' => 'fas fa-fw fa-table',
            ],
            (object) [
                'title' => 'Management Surat',
                'icon' => 'fas fa-fw fa-inbox',
                'submenu' => [
                    (object) ['title' => 'Permintaan Surat', 'path' => 'permintaan-surat'],
                    (object) ['title' => 'Surat Selesai', 'path' => 'surat-selesai'],
                ],
            ],
            (object) [
                'title' => 'Management User',
                'icon' => 'fas fa-fw fa-users',
                'submenu' => [
                    (object) ['title' => 'Daftar Akun', 'path' => 'account-list'],
                    (object) ['title' => 'Permintaan Akun', 'path' => 'account-request'],
                ],
            ],
            (object) [
                'title' => 'Laporan Surat',
                'icon' => 'fas fa-fw fa-file-alt',
                'submenu' => [
                    (object) ['title' => 'Surat Domisili', 'path' => 'laporan-surat/domisili'],
                    (object) ['title' => 'Surat Tidak Mampu', 'path' => 'laporan-surat/tidak-mampu'],
                    (object) ['title' => 'Surat Usaha', 'path' => 'laporan-surat/usaha'],
                    (object) ['title' => 'Surat Penghasilan Ortu', 'path' => 'laporan-surat/penghasilan-ortu'],
                    (object) ['title' => 'Surat Belum Bekerja', 'path' => 'laporan-surat/belum-bekerja'],
                    (object) ['title' => 'Surat Belum Menikah', 'path' => 'laporan-surat/belum-menikah'],
                    (object) ['title' => 'Surat Cerai', 'path' => 'laporan-surat/cerai'],
                    (object) ['title' => 'Surat Janda', 'path' => 'laporan-surat/janda'],
                    (object) ['title' => 'Surat Duda', 'path' => 'laporan-surat/duda'],
                    (object) ['title' => 'Surat Pisah', 'path' => 'laporan-surat/pisah'],
                    (object) ['title' => 'Surat Yatim', 'path' => 'laporan-surat/yatim'],
                    (object) ['title' => 'Surat Ikut Orang Tua', 'path' => 'laporan-surat/ikut-ortu'],
                    (object) ['title' => 'Surat Izin Orang Tua', 'path' => 'laporan-surat/izin-orang-tua'],
                    (object) ['title' => 'Surat Izin Suami', 'path' => 'laporan-surat/izin-suami'],
                    (object) ['title' => 'Surat Beda Nama', 'path' => 'laporan-surat/beda-nama'],
                    (object) ['title' => 'Surat Kelahiran', 'path' => 'laporan-surat/kelahiran'],
                    (object) ['title' => 'Surat Kematian', 'path' => 'laporan-surat/kematian'],
                    (object) ['title' => 'Surat Perwalian', 'path' => 'laporan-surat/perwalian'],
                    (object) ['title' => 'Surat Pindah', 'path' => 'laporan-surat/pindah'],
                    (object) ['title' => 'Surat Tanah', 'path' => 'laporan-surat/tanah'],
                    (object) ['title' => 'Surat Ahli Waris', 'path' => 'laporan-surat/ahli-waris'],
                    (object) ['title' => 'Surat Hilang', 'path' => 'laporan-surat/hilang'],
                    (object) ['title' => 'Surat Rekomendasi', 'path' => 'laporan-surat/rekomendasi'],
                ],
            ],
        ],
        2 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Permintaan Surat',
                'path' => 'permintaan-surat',
                'icon' => 'fas fa-envelope-open-text',
            ],
            (object) [
                'title' => 'Surat Selesai',
                'path' => 'surat-selesai',
                'icon' => 'fas fa-envelope',
            ],
        ],
    ];
@endphp
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
        <div class="sidebar-brand-icon rotate-n-15">
            {{-- <i class="fas fa-laugh-wink"></i> --}}
        </div>
        <div class="sidebar-brand-text mx-3">SURAT-DESA</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    {{-- <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li> --}}

    {{-- <!-- Divider -->
    <hr class="sidebar-divider"> --}}

    {{-- <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Data
    </div> --}}

    {{-- <!-- Nav Item - Pengguna -->
    <li class="nav-item">
        <a class="nav-link" href="/pengguna">
            <i class="fas fa-users"></i>
            <span>Pengguna</span></a>
    </li> --}}

    <!-- Nav Item - Penduduk -->
    {{-- @auth
        @foreach ($menus[auth()->user()->role_id] as $menu)
            <li class="nav-item {{ request()->is($menu->path . '*') ? 'active' : '' }}">
                <a class="nav-link" href="/{{ $menu->path }}">
                    <i class="{{ $menu->icon }}"></i>
                    <span>{{ $menu->title }}</span></a>
            </li>
        @endforeach
    @endauth --}}

    @auth
        @foreach ($menus[auth()->user()->role_id] ?? [] as $menu)
            @if (isset($menu->submenu))
                {{-- MENU DENGAN SUBMENU --}}
                <li class="nav-item {{ request()->is(Str::before($menu->submenu[0]->path, '/') . '*') ? 'active' : '' }}">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapse{{ Str::slug($menu->title) }}" aria-expanded="true"
                        aria-controls="collapse{{ Str::slug($menu->title) }}">
                        <i class="{{ $menu->icon }}"></i>
                        <span>{{ $menu->title }}</span>
                    </a>
                    <div id="collapse{{ Str::slug($menu->title) }}" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            @foreach ($menu->submenu as $sub)
                                <a class="collapse-item {{ request()->is($sub->path . '*') ? 'active' : '' }}"
                                    href="{{ url($sub->path) }}">{{ $sub->title }}</a>
                            @endforeach
                        </div>
                    </div>
                </li>
            @else
                {{-- MENU BIASA --}}
                <li class="nav-item {{ request()->is($menu->path . '*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url($menu->path) }}">
                        <i class="{{ $menu->icon }}"></i>
                        <span>{{ $menu->title }}</span>
                    </a>
                </li>
            @endif
        @endforeach
    @endauth


    {{-- <!-- Nav Item - Surat -->
    <li class="nav-item">
        <a class="nav-link" href="/surat">
            <i class="fas fa-inbox"></i>
            <span>Surat</span></a>
    </li> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
