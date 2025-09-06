<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="/dashboard">SIE APPLICATION</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="/dashboard">SIE</a>
        </div>

        @if (Auth::guard($guard)->user()->level_id === 1)
            <ul class="sidebar-menu">
                <li class="menu-header">Dashboard</li>
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a class="nav-link" href="/dashboard"><i
                            class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-header">Users</li>
                <li class="{{ Request::is('pembina*') ? 'active' : '' }}"><a class="nav-link" href="/pembina"><i
                            class="fas fa-users"></i> <span>Pembina</span></a>
                <li class="{{ Request::is('pelatih*') ? 'active' : '' }}"><a class="nav-link" href="/pelatih"><i
                            class="fas fa-users"></i> <span>Pelatih</span></a>
                <li class="{{ Request::is('siswa*') ? 'active' : '' }}"><a class="nav-link" href="/siswa"><i
                            class="fas fa-users"></i> <span>Siswa</span></a>
                <li class="menu-header">Setting</li>
                <li class="{{ Request::is('level*') ? 'active' : '' }}"><a class="nav-link" href="/level"><i
                            class="fas fa-cogs"></i> <span>Level</span></a>
            </ul>
        @elseif (Auth::guard($guard)->user()->level_id === 2)
            <ul class="sidebar-menu">
                <li class="menu-header">Dashboard</li>
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a class="nav-link" href="/dashboard"><i
                            class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-header">Ekstrakurikuler</li>
                <li class="{{ Request::is('ekstrakurikuler*') ? 'active' : '' }}"><a class="nav-link"
                        href="/ekstrakurikuler"><i class="fas fa-list-ul"></i> <span>Ekstrakurikuler</span></a>
                <li class="menu-header">Laporan</li>
                <li class="{{ Request::is('laporanEkstrakurikuler') ? 'active' : '' }}"><a class="nav-link"
                        href="/laporanEkstrakurikuler"><i class="fas fa-file-pdf"></i>
                        <span>Ekstrakurikuler</span></a>
                <li class="{{ Request::is('laporanPenilaian') ? 'active' : '' }}"><a class="nav-link"
                        href="/laporanPenilaian"><i class="fas fa-file-excel"></i> <span>Penilaian</span></a>
            </ul>
        @elseif (Auth::guard($guard)->user()->level_id === 3)
            <ul class="sidebar-menu">
                <li class="menu-header">Dashboard</li>
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a class="nav-link" href="/dashboard"><i
                            class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-header">Ekstrakurikuler</li>
                <li class="{{ Request::is('pelatihEkstrakurikuler') ? 'active' : '' }}"><a class="nav-link"
                        href="/pelatihEkstrakurikuler"><i class="fas fa-list-ul"></i>
                        <span>Ekstrakurikuler</span></a>
                <li class="{{ Request::is('penilaian*') ? 'active' : '' }}"><a class="nav-link" href="/penilaian"><i
                            class="fas fa-users"></i> <span>Penilaian</span></a>
            </ul>
        @elseif (Auth::guard($guard)->user()->level_id === 4)
            <ul class="sidebar-menu">
                <li class="menu-header">Dashboard</li>
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a class="nav-link" href="/dashboard"><i
                            class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-header">Ekstrakurikuler</li>
                <li class="{{ Request::is('siswaEkstrakurikuler*') ? 'active' : '' }}"><a class="nav-link"
                        href="/siswaEkstrakurikuler"><i class="fas fa-users"></i>
                        <span>Ekstrakurikuler</span></a>
                <li class="{{ Request::is('jadwalEkstrakurikuler') ? 'active' : '' }}"><a class="nav-link"
                        href="/jadwalEkstrakurikuler"><i class="fas fa-clock"></i> <span>Lihat Jadwal</span></a>
            </ul>
        @endif

    </aside>
</div>
