@php
$homeLink = null;

if (Auth::user()->role == 'student') {
$homeLink = route('dashboard.bimbingan.index');
} elseif (Auth::user()->role == 'lecturer') {
$homeLink = route('dashboard.atur-jadwal-bimbingan.index');
} elseif (Auth::user()->role == 'hod') {
$homeLink = route('dashboard.aktivitas-bimbingan.index');
} elseif (Auth::user()->role == 'admin') {
$homeLink = route('dashboard');
}
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu app-sidebar"
    style="background: linear-gradient(180deg, #002B5B 0%, #014F86 60%, #FFD60A 100%); color: white;">

    <!-- Brand -->
    <div class="app-brand" style="padding: 1.2rem;">
        <a href="{{ $homeLink }}" class="app-brand-link d-flex align-items-center text-decoration-none">
            <div class="d-flex align-items-center w-100">
                <div style="
                    width: 48px; height: 48px;
                    background: rgba(255, 255, 255, 0.15);
                    border-radius: 12px;
                    display: flex; align-items: center; justify-content: center;
                    margin-right: 12px;
                    border: 1px solid rgba(255, 255, 255, 0.25);
                    backdrop-filter: blur(6px);
                    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                ">
                    <img src="{{ asset('logo-sttpati.png') }}" alt="Logo STT Pati"
                        style="width: 32px; height: 32px; object-fit: contain; filter: brightness(0) invert(1);">
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold" style="font-size: 18px; color: #FFD60A;">
                        SIBING STT Pati
                    </div>
                    <div style="font-size: 12px; color: rgba(255,255,255,0.85);">
                        Sistem Bimbingan Skripsi
                    </div>
                </div>
            </div>
        </a>

        <a href="javascript:void(0);"
            class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none text-white">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-3" style="--hover-bg: rgba(255, 214, 10, 0.15);">

        {{-- Role-based menu: Student --}}
        @if(Auth::user()->role === 'student')
        <li class="menu-header small text-uppercase mt-3 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-user-graduate me-2" style="font-size: 12px;"></i>
                MENU MAHASISWA
            </span>
        </li>

        <li class="menu-item {{ request()->is('bimbingan*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon fas fa-list-check me-2"></i>
                <div data-i18n="Bimbingan">Bimbingan Skripsi</div>
                <i class="menu-arrow fas fa-chevron-down ms-auto"></i>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('dashboard.bimbingan.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.bimbingan.index') }}" class="menu-link">
                        <i class="fas fa-comments me-2"></i>
                        <div data-i18n="Bimbingan">Semua Bimbingan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.bimbingan-1.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.bimbingan-1.index') }}" class="menu-link">
                        <i class="fas fa-user-tie me-2"></i>
                        <div data-i18n="Dosen Pembimbing 1">Pembimbing 1</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.bimbingan-2.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.bimbingan-2.index') }}" class="menu-link">
                        <i class="fas fa-user-graduate me-2"></i>
                        <div data-i18n="Dosen Pembimbing 2">Pembimbing 2</div>
                    </a>
                </li>
            </ul>
        </li>
        @endif

        {{-- Role-based menu: Lecturer --}}
        @if(Auth::user()->role === 'lecturer')
        <li class="menu-header small text-uppercase mt-3 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-chalkboard-teacher me-2" style="font-size: 12px;"></i>
                MENU DOSEN
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.atur-jadwal-bimbingan.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.atur-jadwal-bimbingan.index') }}" class="menu-link">
                <i class="menu-icon fas fa-calendar-alt me-2"></i>
                <div data-i18n="Jadwal Bimbingan">Jadwal Bimbingan</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.mahasiswa-bimbingan.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.mahasiswa-bimbingan.index') }}" class="menu-link">
                <i class="menu-icon fas fa-users me-2"></i>
                <div data-i18n="Bimbingan Mahasiswa">Mahasiswa Bimbingan</div>
            </a>
        </li>
        @endif

        {{-- Role-based menu: HOD --}}
        @if(Auth::user()->role === 'hod')
        <li class="menu-header small text-uppercase mt-3 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-user-tie me-2" style="font-size: 12px;"></i>
                MENU KETUA JURUSAN
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.aktivitas-bimbingan.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.aktivitas-bimbingan.index') }}" class="menu-link">
                <i class="menu-icon fas fa-chart-line me-2"></i>
                <div data-i18n="Aktivitas Bimbingan">Aktivitas Bimbingan</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.ujian-hasil.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.ujian-hasil.index') }}" class="menu-link">
                <i class="menu-icon fas fa-clipboard-check me-2"></i>
                <div data-i18n="Ujian Hasil">Persetujuan Ujian</div>
            </a>
        </li>

        <li
            class="menu-item {{ request()->routeIs('dashboard.monitoring.*') || request()->routeIs('dashboard.analytics.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon fas fa-chart-line me-2"></i>
                <div data-i18n="Monitoring">Monitoring & Analytics</div>
                <i class="menu-arrow fas fa-chevron-down ms-auto"></i>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('dashboard.analytics.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.analytics.index') }}" class="menu-link">
                        <i class="fas fa-chart-pie me-2"></i>
                        <div data-i18n="Analytics">Analytics Dashboard</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.index') }}" class="menu-link">
                        <i class="fas fa-list me-2"></i>
                        <div data-i18n="Bimbingan">Daftar Bimbingan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.workload') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.workload') }}" class="menu-link">
                        <i class="fas fa-chart-bar me-2"></i>
                        <div data-i18n="Workload">Workload Dosen</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.progress') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.progress') }}" class="menu-link">
                        <i class="fas fa-chart-line me-2"></i>
                        <div data-i18n="Progress">Progress Mahasiswa</div>
                    </a>
                </li>
            </ul>
        </li>
        @endif

        {{-- Role-based menu: Admin --}}
        @if(Auth::user()->role === 'admin')
        <li class="menu-header small text-uppercase mt-3 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-user-shield me-2" style="font-size: 12px;"></i>
                MENU ADMINISTRATOR
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard') && !request()->is('dashboard/*') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon fas fa-tachometer-alt me-2"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('dashboard/kelola-user*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.kelola-user.index') }}" class="menu-link">
                <i class="menu-icon fas fa-users-cog me-2"></i>
                <div data-i18n="Kelola User">Kelola Pengguna</div>
            </a>
        </li>

        <li
            class="menu-item {{ request()->routeIs('dashboard.monitoring.*') || request()->routeIs('dashboard.analytics.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon fas fa-chart-line me-2"></i>
                <div data-i18n="Monitoring">Monitoring & Analytics</div>
                <i class="menu-arrow fas fa-chevron-down ms-auto"></i>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('dashboard.analytics.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.analytics.index') }}" class="menu-link">
                        <i class="fas fa-chart-pie me-2"></i>
                        <div data-i18n="Analytics">Analytics Dashboard</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.index') }}" class="menu-link">
                        <i class="fas fa-list me-2"></i>
                        <div data-i18n="Bimbingan">Daftar Bimbingan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.workload') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.workload') }}" class="menu-link">
                        <i class="fas fa-chart-bar me-2"></i>
                        <div data-i18n="Workload">Workload Dosen</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.monitoring.progress') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.monitoring.progress') }}" class="menu-link">
                        <i class="fas fa-chart-line me-2"></i>
                        <div data-i18n="Progress">Progress Mahasiswa</div>
                    </a>
                </li>
            </ul>
        </li>

        {{-- Data Master --}}
        <li class="menu-header small text-uppercase mt-4 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-database me-2" style="font-size: 12px;"></i>
                DATA MASTER
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.student.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.student.index') }}" class="menu-link">
                <i class="menu-icon fas fa-user-graduate me-2"></i>
                <div data-i18n="Mahasiswa">Data Mahasiswa</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.lecturer.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.lecturer.index') }}" class="menu-link">
                <i class="menu-icon fas fa-chalkboard-user me-2"></i>
                <div data-i18n="Dosen">Data Dosen</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.kajur.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.kajur.index') }}" class="menu-link">
                <i class="menu-icon fas fa-user-tie me-2"></i>
                <div data-i18n="Kajur">Ketua Jurusan</div>
            </a>
        </li>

        {{-- System Administration --}}
        <li class="menu-header small text-uppercase mt-4 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-shield-alt me-2" style="font-size: 12px;"></i>
                SISTEM ADMIN
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('dashboard.audit.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.audit.index') }}" class="menu-link">
                <i class="menu-icon fas fa-clipboard-list me-2"></i>
                <div data-i18n="Audit">Audit Trail</div>
            </a>
        </li>
        @endif

        <!-- Common Menu -->
        <li class="menu-header small text-uppercase mt-4 mb-2">
            <span class="menu-header-text">
                <i class="fas fa-cog me-2" style="font-size: 12px;"></i>
                PENGATURAN
            </span>
        </li>

        <li class="menu-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <a href="{{ route('profile.edit') }}" class="menu-link">
                <i class="menu-icon fas fa-user-circle me-2"></i>
                <div data-i18n="Profil">Profil Saya</div>
            </a>
        </li>

        <!-- Footer Sidebar -->
        <!-- <li class="mt-5 px-3">
            <div class="text-center">
                <div style="
                    width: 70px; height: 70px;
                    background: rgba(255, 255, 255, 0.15);
                    border-radius: 50%;
                    display: flex; align-items: center; justify-content: center;
                    margin: 0 auto 16px;
                    backdrop-filter: blur(6px);
                    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
                    border: 1px solid rgba(255,255,255,0.2);
                ">
                    <img src="{{ asset('logo-sttpati.png') }}" alt="Logo STT Pati"
                        style="width: 42px; height: 42px; object-fit: contain; filter: brightness(0) invert(1);">
                </div>
                <div style="font-size: 13px; line-height: 1.4; color: #fff;">
                    <div class="fw-bold" style="color: #FFD60A;">Sekolah Tinggi Teknik Pati</div>
                    <div class="fw-medium" style="font-size: 11px; margin-top: 4px;">
                        PATITECH.ID
                    </div>
                    <div style="font-size: 10px; margin-top: 8px; opacity: 0.8;">
                        © {{ date('Y') }} SIBING - Sistem Bimbingan Skripsi
                    </div>
                </div>
            </div>
        </li> -->
    </ul>
</aside>