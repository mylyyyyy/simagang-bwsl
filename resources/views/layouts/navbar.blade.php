<form class="form-inline mr-auto">
    <ul class="navbar-nav mr-3">
        <li>
            <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a>
        </li>
        <!-- Search Icon -->
        <li>
            <a href="#" class="nav-link nav-link-lg" data-toggle="search" id="searchIcon">
                <i class="fas fa-search"></i>
            </a>
        </li>
    </ul>
</form>

<!-- Search Form (Hidden by Default) -->
<div class="search-element" id="searchForm" style="display: none;">
    <input class="form-control" type="search" placeholder="Search..." aria-label="Search" data-width="250" />
    <button class="btn" type="submit">
        <i class="fas fa-search"></i>
    </button>
</div>

<ul class="navbar-nav navbar-right">
    <li class="dropdown">
        <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user p-0">
            {{-- Menggunakan foto profil dari database atau fallback ke UI Avatars --}}
            <img alt="image"
                 src="{{ Auth::user()->profile_picture ? Auth::user()->profile_picture : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=7F9CF5&background=EBF4FF' }}"
                 class="rounded-circle mr-1 profile-avatar-sm" {{-- Tambah kelas baru --}}
                 width="35" height="35">
            <div class="d-sm-none d-lg-inline-block">Hi, {{ auth()->user()->name }}</div>
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow-lg animated--grow-in">
            {{-- HANYA LOGOUT --}}
            <a href="#" class="dropdown-item has-icon text-danger"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="post">
                @csrf
            </form>
        </div>
    </li>
</ul>

<!-- Script for Toggling Search Bar -->
<script>
    document.getElementById('searchIcon').addEventListener('click', function() {
        var searchForm = document.getElementById('searchForm');
        // Toggle search form visibility
        if (searchForm.style.display === 'none') {
            searchForm.style.display = 'block';
        } else {
            searchForm.style.display = 'none';
        }
    });
</script>

@push('styles')
<style>
    /* CSS baru untuk memastikan avatar bulat sempurna dan tidak penyok */
    .profile-avatar-sm {
        width: 35px;
        height: 35px;
        object-fit: cover; /* Penting: Memastikan gambar mengisi area tanpa penyok */
        border-radius: 50%; /* Memastikan bentuk bulat */
    }
    /* Jika Anda memiliki avatar di tempat lain dengan ukuran berbeda, buat kelas terpisah */
    /* Contoh untuk avatar di dropdown header jika Anda mengembalikannya */
    /* .profile-avatar-lg {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
    } */

    /* Styling dropdown menu jika diperlukan */
    .dropdown-menu.animated--grow-in {
        transform-origin: top right;
        animation-name: growIn;
        animation-duration: .2s;
        animation-fill-mode: forwards;
    }
    @keyframes growIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>
@endpush