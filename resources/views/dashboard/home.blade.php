@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="section">
    {{-- Bagian Welcome Back (atas halaman) --}}
    <div class="section-header">
        <div class="row align-items-center w-100">
            <div class="col-md-9 col-sm-12">
                <h1 class="mb-0">
                    {{-- Menggunakan UI Avatars karena kolom profile_picture tidak ada --}}
                    <img alt="avatar" src="{{ 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=7F9CF5&background=EBF4FF' }}" class="rounded-circle mr-2" width="40">
                    Welcome back, {{ Auth::user()->name }}!
                </h1>
                <div class="section-header-breadcrumb d-flex align-items-center mt-1">
                    <div class="badge badge-primary mr-2">{{ ucfirst(Auth::user()->role) }} Sistem</div> {{-- Menampilkan role user --}}
                    <div class="badge badge-info">Online</div> {{-- Contoh status online --}}
                </div>
            </div>
            <div class="col-md-3 col-sm-12 text-md-right text-left mt-2 mt-md-0">
                <h5 class="mb-0 text-muted">
                    <i class="fas fa-users mr-1"></i> {{ $jumlahPemagang }} Pemagang Aktif
                    <i class="fas fa-user-tie ml-3 mr-1"></i> {{ $jumlahStaff }} Staff
                </h5>
            </div>
        </div>
    </div>

    <div class="section-body">
        {{-- Pesan Sukses/Error --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            {{-- Status Aktivitas Cards (Accepted, Declined, Pending) --}}
            <div class="col-lg-4 col-md-4 col-sm-12 mb-4">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Aktivitas Accepted</h4>
                        </div>
                        <div class="card-body">
                            {{ $acceptedAktivitasCount }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 mb-4">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-times"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Aktivitas Declined</h4>
                        </div>
                        <div class="card-body">
                            {{ $declinedAktivitasCount }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 mb-4">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Aktivitas Pending</h4>
                        </div>
                        <div class="card-body">
                            {{ $pendingAktivitasCount }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Latest Kinerja Harian Section (All Users) --}}
            <div class="col-lg-8 col-md-12 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Latest Kinerja Harian (Semua Pemagang)</h4>
                        <div class="card-header-action">
                            @if(!$showAllKinerja)
                                <a href="{{ route('dashboard.home', ['showAllKinerja' => true]) }}" class="btn btn-primary">View All</a>
                            @else
                                <a href="{{ route('dashboard.home') }}" class="btn btn-secondary">Show Less</a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-border">
                            @forelse($adminLatestKinerjaHarian as $kinerja)
                            <li class="media">
                                {{-- Menggunakan inisial karena profile_picture tidak ada --}}
                                <div class="avatar-item avatar-sm bg-info rounded-circle mr-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2em;">
                                    {{ strtoupper(substr($kinerja->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="media-body">
                                    <div class="float-right">
                                        @if($kinerja->status == 'accepted')
                                            <div class="badge badge-success">Accepted</div>
                                        @elseif($kinerja->status == 'declined')
                                            <div class="badge badge-danger">Declined</div>
                                        @else
                                            <div class="badge badge-secondary">Pending</div>
                                        @endif
                                        <div class="text-small text-muted">{{ \Carbon\Carbon::parse($kinerja->tanggal)->format('d F Y') }}</div>
                                    </div>
                                    <div class="media-title">{{ $kinerja->user->name ?? 'N/A' }} - {{ $kinerja->nama_aktivitas }}</div>
                                    <span class="text-small text-muted">{{ Str::limit($kinerja->deskripsi, 80) }}</span>
                                </div>
                            </li>
                            @empty
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Belum ada kinerja harian yang tercatat.</div>
                                    <span class="text-small text-muted">Tidak ada aktivitas terbaru dari pemagang.</span>
                                </div>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            {{-- To-Do List Card (Pending Activities for Admin Review) --}}
            <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                <div class="card card-primary">
                    <div class="card-header">
                        <h4>To-Do List (Review Aktivitas)</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-border">
                            @forelse($adminTodoList as $todo)
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">
                                        <i class="far fa-circle text-primary mr-2"></i> {{ $todo->user->name ?? 'N/A' }} - {{ $todo->nama_aktivitas }}
                                    </div>
                                    <span class="text-small text-muted">Tanggal: {{ \Carbon\Carbon::parse($todo->tanggal)->format('d M Y') }}</span>
                                </div>
                            </li>
                            @empty
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Tidak ada aktivitas pending untuk direview.</div>
                                </div>
                            </li>
                            @endforelse
                        </ul>
                        <a href="{{ route('staff.aktivitas.index', ['status' => 'pending']) }}" class="btn btn-primary btn-block">Lihat Semua Pending</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Absensi Overview (Menggantikan Latest Projects) --}}
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Ringkasan Absensi Terbaru</h4>
                        <div class="card-header-action">
                            @if(!$showAllAbsensi)
                                <a href="{{ route('dashboard.home', ['showAllAbsensi' => true]) }}" class="btn btn-primary">View All</a>
                            @else
                                <a href="{{ route('dashboard.home') }}" class="btn btn-secondary">Show Less</a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-sm-6 text-center mb-3">
                                <div class="card bg-success text-white py-3">
                                    <div class="card-body">
                                        <i class="fas fa-user-check fa-2x mb-2"></i>
                                        <h5 class="mb-0">Hadir Hari Ini</h5>
                                        <p class="display-4 mb-0">{{ $hadirTodayCount }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 text-center mb-3">
                                <div class="card bg-info text-white py-3">
                                    <div class="card-body">
                                        <i class="fas fa-user-clock fa-2x mb-2"></i>
                                        <h5 class="mb-0">Izin Hari Ini</h5>
                                        <p class="display-4 mb-0">{{ $izinTodayCount }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 text-center mb-3">
                                <div class="card bg-warning text-white py-3">
                                    <div class="card-body">
                                        <i class="fas fa-user-injured fa-2x mb-2"></i>
                                        <h5 class="mb-0">Sakit Hari Ini</h5>
                                        <p class="display-4 mb-0">{{ $sakitTodayCount }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 text-center mb-3">
                                <div class="card bg-danger text-white py-3">
                                    <div class="card-body">
                                        <i class="fas fa-user-slash fa-2x mb-2"></i>
                                        <h5 class="mb-0">Alpha Hari Ini</h5>
                                        <p class="display-4 mb-0">{{ $alphaTodayCount }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mt-4">Riwayat Absensi Terbaru</h5>
                        <ul class="list-unstyled list-unstyled-border">
                            @forelse($latestAbsensiRecords as $absensi)
                            <li class="media">
                                <div class="avatar-item avatar-sm bg-secondary rounded-circle mr-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2em;">
                                    {{ strtoupper(substr($absensi->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="media-body">
                                    <div class="float-right">
                                        @if($absensi->status == 'hadir')
                                            <div class="badge badge-success">Hadir</div>
                                        @elseif($absensi->status == 'izin')
                                            <div class="badge badge-info">Izin</div>
                                        @elseif($absensi->status == 'sakit')
                                            <div class="badge badge-warning">Sakit</div>
                                        @elseif($absensi->status == 'alpha')
                                            <div class="badge badge-danger">Alpha</div>
                                        @else
                                            <div class="badge badge-secondary">Tidak Diketahui</div>
                                        @endif
                                        <div class="text-small text-muted">{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d F Y') }}</div>
                                    </div>
                                    <div class="media-title">{{ $absensi->user->name ?? 'N/A' }}</div>
                                    <span class="text-small text-muted">Status Absensi: {{ ucfirst($absensi->status) }}</span>
                                </div>
                            </li>
                            @empty
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Belum ada catatan absensi terbaru.</div>
                                </div>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script>
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    })
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    .card-statistic-1 {
        position: relative;
        overflow: hidden;
    }
    .card-statistic-1 .card-icon {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        text-align: center;
        line-height: 60px;
        font-size: 24px;
        color: #fff;
    }
    .card-statistic-1 .card-wrap {
        margin-left: 90px;
    }
    .card-statistic-1 .card-header h4 {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .card-statistic-1 .card-body {
        font-size: 28px;
        font-weight: 700;
        color: #343a40;
    }

    .list-unstyled-border .media {
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .list-unstyled-border .media:last-child {
        border-bottom: none;
    }
    .media-title {
        font-weight: 600;
        margin-bottom: 5px;
    }
    .section-header-breadcrumb .badge {
        font-size: 0.8em;
        padding: .4em .6em;
    }
    .avatar-item {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background-color: #6c757d;
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        flex-shrink: 0;
    }
    /* Style untuk card absensi overview */
    .card.bg-success, .card.bg-info, .card.bg-warning, .card.bg-danger {
        color: white !important;
    }
    .card.bg-success .card-body, .card.bg-info .card-body, .card.bg-warning .card-body, .card.bg-danger .card-body {
        padding: 15px;
    }
    .card.bg-success i, .card.bg-info i, .card.bg-warning i, .card.bg-danger i {
        color: rgba(255,255,255,0.8);
    }
</style>
@endpush