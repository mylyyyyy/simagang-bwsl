<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="#">SIMAG Apps</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="#">SiMag</a>
    </div>
    <ul class="sidebar-menu">
        {{-- Bagian 'Main' --}}
        <li class="menu-header">Main</li>

        @if(Auth::user()->role == 'admin')
            {{-- Menu untuk Admin --}}
            <li class="nav-item {{ Request::is('admin/dashboard*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.home') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            </li>
            <li class="nav-item dropdown {{ Request::is('admin/users*') ? 'active' : '' }}">
                <a class="nav-link has-dropdown" href="#" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-users-cog"></i> <span>Kelola Data Pengguna</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('admin/users/staff*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('users.staff.index') }}"><i class="fas fa-user-tie mr-2"></i> Staff Pembimbing</a></li>
                    <li class="{{ Request::is('admin/users/pemagang*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('users.pemagang.index') }}"><i class="fas fa-user-graduate mr-2"></i> Pemagang</a></li>
                </ul>
            </li>

        @elseif(Auth::user()->role == 'staff')
            {{-- Menu untuk Staff --}}
            <li class="nav-item {{ Request::is('staff') || Request::is('staff/home') ? 'active' : '' }}"><a href="{{ route('staff.home') }}" class="nav-link"><i class="fas fa-user-cog"></i> <span>Dashboard</span></a></li>
            <li class="nav-item {{ Request::is('staff/pendaftaran*') ? 'active' : '' }}"><a href="{{ route('staff.pendaftaran.index') }}" class="nav-link"><i class="fas fa-user-check"></i> <span>Acc Pendaftar</span></a></li>
            <li class="nav-item {{ Request::is('staff/peserta*') ? 'active' : '' }}"><a href="{{ route('staff.peserta.index') }}" class="nav-link"><i class="fas fa-users"></i> <span>Kelola Peserta</span></a></li>
            <li class="nav-item {{ Request::is('staff/tugas*') ? 'active' : '' }}"><a href="{{ route('staff.tugas.index') }}" class="nav-link"><i class="fas fa-clipboard-list"></i> <span>Kelola Tugas</span></a></li>
            <li class="nav-item {{ Request::is('staff/aktivitas*') ? 'active' : '' }}"><a href="{{ route('staff.aktivitas.index') }}" class="nav-link"><i class="fas fa-tasks"></i> <span>Kelola Aktivitas</span></a></li>
            <li class="nav-item {{ Request::is('staff/absensi*') ? 'active' : '' }}"><a href="{{ route('staff.absensi.index') }}" class="nav-link"><i class="fas fa-calendar-alt"></i> <span>Kelola Absensi</span></a></li>
            <li class="nav-item {{ Request::is('staff/nilai*') ? 'active' : '' }}"><a href="{{ route('staff.nilai.index') }}" class="nav-link"><i class="fas fa-certificate"></i> <span>Input Penilaian</span></a></li>
            <li class="nav-item {{ Request::is('staff/penilaian*') ? 'active' : '' }}"><a href="{{ route('staff.penilaian.select') }}" class="nav-link"><i class="fas fa-star-half-alt"></i> <span>Hasil Penilaian</span></a></li>
            <li class="nav-item {{ Request::is('staff/sertifikat*') ? 'active' : '' }}"><a href="{{ route('staff.sertifikat.index') }}" class="nav-link"><i class="fas fa-award"></i> <span>Manajemen Sertifikat</span></a></li>
            
            <li class="menu-header">Pengaturan</li>
            <li class="nav-item {{ Request::is('staff/profile*') ? 'active' : '' }}"><a href="{{ route('staff.profile.edit') }}" class="nav-link"><i class="fas fa-user-cog"></i> <span>Profil Saya</span></a></li>

        @elseif(Auth::user()->role == 'pemagang' || Auth::user()->role == 'pendaftar')
            {{-- Menu untuk Pemagang / Pendaftar --}}
            <li class="nav-item {{ Request::is('pemagang') || Request::is('pemagang/home') ? 'active' : '' }}"><a href="{{ route('pemagang.home') }}" class="nav-link"><i class="fas fa-user-graduate"></i> <span>Dashboard</span></a></li>
            
            @if(Auth::user()->role == 'pemagang')
                <li class="nav-item {{ Request::is('pemagang/aktivitas*') ? 'active' : '' }}"><a href="{{ route('pemagang.aktivitas.tambah') }}" class="nav-link"><i class="fas fa-tasks"></i> <span>Aktivitas</span></a></li>
                <li class="nav-item {{ Request::is('pemagang/absensi*') ? 'active' : '' }}"><a href="{{ route('pemagang.absensi.tambah') }}" class="nav-link"><i class="fas fa-calendar-check"></i> <span>Absensi</span></a></li>
                <li class="nav-item {{ Request::is('pemagang/sertifikat*') ? 'active' : '' }}"><a href="{{ route('pemagang.sertifikat.showMy') }}" class="nav-link"><i class="fas fa-file-download"></i> <span>Sertifikat Saya</span></a></li>
            @endif

            <li class="menu-header">Pengaturan</li>
            <li class="nav-item {{ Request::is('pemagang/profile*') ? 'active' : '' }}"><a href="{{ route('pemagang.profile.edit') }}" class="nav-link"><i class="fas fa-user-cog"></i> <span>Profil Saya</span></a></li>
        @endif

        {{-- [BARU] Tombol Logout --}}
        <li class="menu-header">Sistem</li>
        <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link text-danger" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
        
    </ul>
</aside>