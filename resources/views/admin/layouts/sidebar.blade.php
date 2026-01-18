<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo_absensi.png') }}" width="180"
                    alt="Logo ABSENSI" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                {{-- TAMPILAN MENU UNTUK ADMIN --}}
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item {{ Request::is('dashboard') ? 'selected' : '' }}">
                    <a class="sidebar-link {{ Request::is('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}" aria-expanded="false">
                        <span><i class="ti ti-layout-dashboard"></i></span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Datamaster</span>
                </li>
                @if (Auth::user()->role == 'admin')
                    
                    <li class="sidebar-item {{ Request::is('users*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('users*') ? 'active' : '' }}"
                            href="{{ route('users.index') }}" aria-expanded="false">
                            <span><i class="ti ti-users"></i></span>
                            <span class="hide-menu">Data Users</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('kelas*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('kelas*') ? 'active' : '' }}"
                            href="{{ route('kelas.index') }}" aria-expanded="false">
                            <span><i class="ti ti-layout-grid"></i></span>
                            <span class="hide-menu">Data Kelas</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('jadwal*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('jadwal*') ? 'active' : '' }}"
                            href="{{ route('jadwal.index') }}" aria-expanded="false">
                            <span><i class="ti ti-calendar"></i></span>
                            <span class="hide-menu">Data Jadwal</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('siswa*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('siswa*') ? 'active' : '' }}"
                            href="{{ route('siswa.index') }}" aria-expanded="false">
                            <span><i class="ti ti-user"></i></span>
                            <span class="hide-menu">Data Siswa</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin-absensi*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin-absensi*') ? 'active' : '' }}"
                            href="{{ route('admin-absensi.index') }}" aria-expanded="false">
                            <span><i class="ti ti-check"></i></span>
                            <span class="hide-menu">Data Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('laporan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('laporan*') ? 'active' : '' }}"
                            href="{{ route('laporan.index') }}" aria-expanded="false">
                            <span><i class="ti ti-file-text"></i></span>
                            <span class="hide-menu">Laporan Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('utility*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('utility*') ? 'active' : '' }}"
                            href="{{ route('utility.index') }}" aria-expanded="false">
                            <span><i class="ti ti-settings"></i></span>
                            <span class="hide-menu">Pengaturan Jam</span>
                        </a>
                    </li>
                @elseif (Auth::user()->role == 'guru')
                    <li class="sidebar-item {{ Request::is('kelas*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('kelas*') ? 'active' : '' }}"
                            href="{{ route('kelas.index') }}" aria-expanded="false">
                            <span><i class="ti ti-layout-grid"></i></span>
                            <span class="hide-menu">Data Kelas</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('jadwal*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('jadwal*') ? 'active' : '' }}"
                            href="{{ route('jadwal.index') }}" aria-expanded="false">
                            <span><i class="ti ti-calendar"></i></span>
                            <span class="hide-menu">Data Jadwal</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('siswa*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('siswa*') ? 'active' : '' }}"
                            href="{{ route('siswa.index') }}" aria-expanded="false">
                            <span><i class="ti ti-user"></i></span>
                            <span class="hide-menu">Data Siswa</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin-absensi*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin-absensi*') ? 'active' : '' }}"
                            href="{{ route('admin-absensi.index') }}" aria-expanded="false">
                            <span><i class="ti ti-check"></i></span>
                            <span class="hide-menu">Data Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('laporan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('laporan*') ? 'active' : '' }}"
                            href="{{ route('laporan.index') }}" aria-expanded="false">
                            <span><i class="ti ti-file-text"></i></span>
                            <span class="hide-menu">Laporan Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('utility*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('utility*') ? 'active' : '' }}"
                            href="{{ route('utility.index') }}" aria-expanded="false">
                            <span><i class="ti ti-settings"></i></span>
                            <span class="hide-menu">Pengaturan Jam</span>
                        </a>
                    </li>
                @else
                    <li class="sidebar-item {{ Request::is('admin-absensi*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin-absensi*') ? 'active' : '' }}"
                            href="{{ route('admin-absensi.index') }}" aria-expanded="false">
                            <span><i class="ti ti-check"></i></span>
                            <span class="hide-menu">Data Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('laporan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('laporan*') ? 'active' : '' }}"
                            href="{{ route('laporan.index') }}" aria-expanded="false">
                            <span><i class="ti ti-file-text"></i></span>
                            <span class="hide-menu">Laporan Absensi</span>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>