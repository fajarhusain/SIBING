<nav class="layout-navbar container-xxl navbar navbar-expand-xl align-items-center" id="layout-navbar"
    style="background: linear-gradient(90deg, #1b5e20, #2e7d32); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

    <!-- Sidebar Toggle -->
    <div class="layout-menu-toggle navbar-nav align-items-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)" onclick="toggleSidebar()">
            <i class="bx bx-menu bx-sm text-white"></i>
        </a>
    </div>

    <!-- Left Section -->
    <div class="navbar-nav align-items-center me-auto">
        <div class="nav-item d-flex align-items-center">
            <img src="{{ asset('logo-sttpati.png') }}" alt="Logo STT Pati" class="me-2"
                style="width: 36px; height: 36px; object-fit: contain; border-radius: 6px; background: white; padding: 3px;">

            <div class="d-none d-md-block">
                <span class="fw-bold text-white" style="font-size: 15px; letter-spacing: .3px;">
                    Sekolah Tinggi Teknik Pati
                </span>
                <div style="font-size: 12px; color: rgba(255,255,255,0.85); line-height: 1.2;">
                    <strong>SIBING</strong> — Sistem Informasi Bimbingan Skripsi
                </div>
            </div>
        </div>
    </div>

    <!-- Right Section -->
    <ul class="navbar-nav flex-row align-items-center ms-auto">

        <!-- Link ke PATITECH -->
        <li class="nav-item me-3">
            <a href="https://patitech.id" target="_blank" class="btn btn-sm"
                style="background: rgba(255,255,255,0.15); color: #fff; border-radius: 8px; padding: 6px 12px; font-size: 13px;">
                <i class="bx bx-globe me-1"></i> PATITECH.ID
            </a>
        </li>

        <!-- Notifikasi -->
        <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
            <a class="nav-link dropdown-toggle hide-arrow btn btn-sm" href="javascript:void(0);"
                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                style="background: rgba(255,255,255,0.15); color: white; border-radius: 8px; padding: 8px 12px;">
                <i class="bx bx-bell bx-sm"></i>
                <span class="badge rounded-pill bg-danger badge-notifications" style="font-size: 10px;">0</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end py-0"
                style="border-radius: 12px; border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.2); min-width: 300px;">
                <li class="dropdown-menu-header border-bottom"
                    style="background: linear-gradient(135deg, #2e7d32, #43a047); color: white; border-radius: 12px 12px 0 0;">
                    <div class="dropdown-header d-flex align-items-center py-3">
                        <h5 class="text-body mb-0 me-auto fw-semibold" style="color: white !important;">Notifikasi</h5>
                    </div>
                </li>
                <li class="dropdown-notifications-list scrollable-container ps-0">
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-bell-off bx-lg mb-2" style="opacity: 0.5;"></i>
                        <p class="mb-0" style="font-size: 14px;">Tidak ada notifikasi</p>
                    </div>
                </li>
            </ul>
        </li>

        <!-- Profil User -->
        <li class="nav-item navbar-dropdown dropdown">
            <a class="nav-link dropdown-toggle hide-arrow btn btn-sm" href="javascript:void(0);"
                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                style="background: rgba(255,255,255,0.15); color: white; border-radius: 8px; padding: 8px 12px;">
                <div class="avatar avatar-online me-2">
                    @if(Auth::user()->photo)
                    <img src="{{ Auth::user()->photoFile }}" alt="User Avatar" class="rounded-circle"
                        style="width: 32px; height: 32px; object-fit: cover; border: 2px solid rgba(255,255,255,0.3);">
                    @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px; background: #a5d6a7; color: #1b5e20; font-weight: 700; font-size: 14px; border: 2px solid rgba(255,255,255,0.3);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    @endif
                </div>
                <div class="d-none d-sm-block">
                    <span class="fw-semibold text-white" style="font-size: 14px;">{{ Auth::user()->name }}</span>
                    <div style="font-size: 11px; color: rgba(255, 255, 255, 0.85); line-height: 1.2;">
                        {{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}
                    </div>
                </div>
            </a>

            <ul class="dropdown-menu dropdown-menu-end py-0"
                style="border-radius: 12px; border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.2); min-width: 300px;">
                <li class="dropdown-menu-header border-bottom"
                    style="background: linear-gradient(135deg, #2e7d32, #43a047); color: white; border-radius: 12px 12px 0 0;">
                    <div class="py-3 px-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                @if(Auth::user()->photo)
                                <div class="avatar avatar-online">
                                    <img src="{{ Auth::user()->photoFile }}" alt="User Avatar" class="rounded-circle"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </div>
                                @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px; background: #a5d6a7; color: #1b5e20; font-weight: 700; font-size: 16px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <span class="fw-semibold d-block text-white">{{ Auth::user()->name }}</span>
                                <small class="text-white opacity-75">{{ Auth::user()->email }}</small>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider" style="margin: 0;">
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('profile.edit') }}">
                        <i class="bx bx-user me-2 text-success"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2"
                        href="{{ route('profile.edit') }}#update-password">
                        <i class="bx bx-cog me-2 text-warning"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0">
                        @csrf
                        <button type="submit"
                            class="btn btn-link dropdown-item d-flex align-items-center py-2 text-danger w-100 text-start"
                            style="border: none; background: none; text-decoration: none;">
                            <i class="bx bx-power-off me-2"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>