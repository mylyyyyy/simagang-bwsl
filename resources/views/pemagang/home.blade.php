@extends('layouts.app')

@section('title', 'Dashboard Pemagang')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .card-statistic-2 .card-stats .card-stats-items .card-stats-item {
            flex: 1;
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
    </style>
@endpush

@section('content')
<section class="section">
    {{-- Bagian Welcome Back --}}
    <div class="section-header">
        <div class="row align-items-center w-100">
            <div class="col-md-9 col-sm-12">
                <h1 class="mb-0">
                    <img alt="avatar" src="{{ 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=7F9CF5&background=EBF4FF' }}" class="rounded-circle mr-2" width="40">
                    Welcome back, {{ Auth::user()->name }}!
                </h1>
                <div class="section-header-breadcrumb d-flex align-items-center mt-1">
                    <div class="badge badge-primary mr-2">Internship</div>
                    @if($pendaftaran && $pendaftaran->status == 'approved')
                        <div class="badge badge-success">Aktif</div>
                    @elseif($pendaftaran && $pendaftaran->status == 'rejected')
                        <div class="badge badge-danger">Ditolak</div>
                    @else
                        <div class="badge badge-warning">Pending</div>
                    @endif
                </div>
            </div>
            <div class="col-md-3 col-sm-12 text-md-right text-left mt-2 mt-md-0">
                <h5 class="mb-0 text-muted">
                    @if($pendaftaran && $pendaftaran->status == 'approved')
                        <i class="fas fa-calendar-check"></i> Total Absensi: {{ $totalAbsensiRecords }}
                    @else
                        <i class="fas fa-info-circle"></i> Status Pendaftaran
                    @endif
                </h5>
            </div>
        </div>
    </div>

    <div class="section-body">
        {{-- Pesan Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        {{-- ... Notifikasi lainnya ... --}}

        {{-- Konten berdasarkan status pendaftaran --}}
        @if(!$pendaftaran)
            <div class="card text-center">
                <div class="card-body py-5">
                    <h4>Anda belum mendaftar magang.</h4>
                    <p class="lead">Silakan daftar untuk dapat memulai aktivitas dan absensi Anda.</p>
                    <a href="{{ route('pemagang.pendaftaran.form') }}" class="btn btn-primary btn-lg mt-2">Daftar Magang Sekarang</a>
                </div>
            </div>
        @elseif($pendaftaran->status != 'approved')
            <div class="card text-center">
                <div class="card-body py-5">
                    @if($pendaftaran->status == 'pending')
                        <h4>Pendaftaran Anda sedang menunggu persetujuan.</h4>
                        <p class="lead">Mohon tunggu hingga pendaftaran Anda disetujui oleh staff.</p>
                        <button class="btn btn-secondary mt-2" disabled><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</button>
                    @else {{-- status 'rejected' --}}
                        <h4 class="text-danger">Pendaftaran Anda Ditolak.</h4>
                        <p class="lead">Silakan hubungi pembimbing. Anda bisa mengajukan ulang pendaftaran.</p>
                        <a href="{{ route('pemagang.pendaftaran.form') }}" class="btn btn-warning btn-lg mt-2">Ajukan Ulang Pendaftaran</a>
                    @endif
                </div>
            </div>
        @else {{-- Jika status 'approved' --}}
            {{-- Dashboard Penuh --}}
            <div class="row">
                {{-- Kinerja Card (Menampilkan status Accepted, Declined, Pending) --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card card-statistic-2">
                        <div class="card-stats">
                            <div class="card-stats-title">Status Kinerja</div>
                            <div class="card-stats-items">
                                <div class="card-stats-item">
                                    <div class="card-stats-item-count text-success">{{ $acceptedKinerja }}</div>
                                    <div class="card-stats-item-label">Accepted</div>
                                </div>
                                <div class="card-stats-item">
                                    <div class="card-stats-item-count text-warning">{{ $pendingKinerja }}</div>
                                    <div class="card-stats-item-label">Pending</div>
                                </div>
                                <div class="card-stats-item">
                                    <div class="card-stats-item-count text-danger">{{ $declinedKinerja }}</div>
                                    <div class="card-stats-item-label">Declined</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-icon shadow-primary bg-primary"><i class="fas fa-tasks"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Total Kinerja Diapprove</h4></div>
                            <div class="card-body">{{ $acceptedKinerja }} / {{ $totalKinerja }}</div>
                            <div class="card-footer pt-0">
                                <p class="mb-0">Progress penyelesaian kinerja Anda</p>
                                <div class="progress mt-2" data-height="6" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" data-width="{{ $persentaseKinerja }}%" aria-valuenow="{{ $persentaseKinerja }}" style="width: {{ $persentaseKinerja }}%;"></div>
                                </div>
                                <div class="text-right mt-1"><span class="text-primary font-weight-bold">{{ $persentaseKinerja }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Absensi Card --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card card-statistic-2">
                        <div class="card-stats">
                            <div class="card-stats-title">Rincian Absensi</div>
                            <div class="card-stats-items">
                                <div class="card-stats-item"><div class="card-stats-item-count">{{ $hadirCount }}</div><div class="card-stats-item-label">Hadir</div></div>
                                <div class="card-stats-item"><div class="card-stats-item-count">{{ $izinCount }}</div><div class="card-stats-item-label">Izin</div></div>
                                <div class="card-stats-item"><div class="card-stats-item-count">{{ $sakitCount }}</div><div class="card-stats-item-label">Sakit</div></div>
                                <div class="card-stats-item"><div class="card-stats-item-count">{{ $alphaCount }}</div><div class="card-stats-item-label">Alpha</div></div>
                            </div>
                        </div>
                        <div class="card-icon shadow-info bg-info"><i class="fas fa-calendar-alt"></i></div>
                        <div class="card-wrap">
                            <div class="card-header"><h4>Total Kehadiran</h4></div>
                            <div class="card-body">{{ $totalAbsensiMasuk }} / {{ $pendaftaran->lama_magang ?? 'N/A' }} Hari</div>
                            <div class="card-footer pt-0">
                                <p class="mb-0">{{ $totalAbsensiMasuk }} hari absensi (hadir/izin/sakit) tercatat</p>
                                <div class="progress mt-2" data-height="6" style="height: 6px;">
                                    <div class="progress-bar bg-info" role="progressbar" data-width="{{ $persentaseKehadiran }}%" aria-valuenow="{{ $persentaseKehadiran }}" style="width: {{ $persentaseKehadiran }}%;"></div>
                                </div>
                                <div class="text-right mt-1"><span class="text-info font-weight-bold">{{ $persentaseKehadiran }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- To-Do List Card --}}
                <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                    <div class="card card-primary">
                        <div class="card-header"><h4>Aktivitas Menunggu Approval</h4></div>
                        <div class="card-body">
                            <ul class="list-unstyled list-unstyled-border">
                                @forelse($todoList as $todo)
                                <li class="media"><div class="media-body"><div class="media-title"><i class="far fa-circle text-primary mr-2"></i> {{ $todo->nama_aktivitas }}</div><span class="text-small text-muted">Untuk tanggal: {{ \Carbon\Carbon::parse($todo->tanggal)->format('d M Y') }}</span></div></li>
                                @empty
                                <li class="media"><div class="media-body text-center py-3"><div class="media-title">👍 Semua tugas sudah di-approve!</div></div></li>
                                @endforelse
                            </ul>
                            <a href="{{ route('pemagang.aktivitas.tambah') }}" class="btn btn-primary btn-block">Catat Aktivitas Baru</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- [DIHAPUS] Row dengan 3 kartu statistik yang sama dihilangkan agar tidak redundan --}}

            {{-- Latest Kinerja Harian Section --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Riwayat Kinerja Harian Terbaru</h4>
                            <div class="card-header-action"><a href="{{ route('pemagang.aktivitas.tambah') }}" class="btn btn-primary">Lihat Semua</a></div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled list-unstyled-border">
                                @forelse($latestKinerjaHarian as $kinerja)
                                <li class="media">
                                    <div class="media-body">
                                        <div class="float-right">
                                            @if($kinerja->status == 'accepted')<div class="badge badge-success">Accepted</div>
                                            @elseif($kinerja->status == 'declined')<div class="badge badge-danger">Declined</div>
                                            @else<div class="badge badge-secondary">Pending</div>
                                            @endif
                                            <div class="text-small text-muted mt-1">{{ \Carbon\Carbon::parse($kinerja->tanggal)->format('d F Y') }}</div>
                                        </div>
                                        <div class="media-title">{{ $kinerja->nama_aktivitas }}</div>
                                        <span class="text-small text-muted">{{ Str::limit($kinerja->deskripsi, 100) }}</span>
                                    </div>
                                </li>
                                @empty
                                <li class="media"><div class="media-body text-center py-3"><div class="media-title">Belum ada kinerja harian yang tercatat.</div><span class="text-small text-muted">Ayo mulai catat aktivitas Anda!</span></div></li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Animasi progress bar
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.progress-bar').forEach(function(el) {
            const width = el.getAttribute('data-width');
            el.style.width = width;
        });
    });
</script>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>