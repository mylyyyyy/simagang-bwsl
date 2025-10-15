@extends('layouts.app')

@section('title', 'Manajemen Sertifikat')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Manajemen Sertifikat</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Sertifikat</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Unggah & Kelola Sertifikat Pemagang</h2>
        <p class="section-lead">
            Pilih peserta magang untuk mengunggah sertifikat mereka atau melihat status sertifikat yang sudah ada.
        </p>

        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Daftar Pemagang</h4>
                <div class="card-header-form">
                    <form action="{{ route('staff.sertifikat.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari nama pemagang..." name="search" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">Cari</button>
                                @if(request('search'))
                                    <a href="{{ route('staff.sertifikat.index') }}" class="btn btn-secondary">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="sertifikatTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 25%;">Nama Pemagang</th>
                                <th style="width: 20%;">Email</th>
                                <th style="width: 20%;">Status Pendaftaran</th>
                                <th style="width: 20%;">Status Sertifikat</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pemagangList as $pemagang)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $pemagang->name }}</td>
                                    <td>{{ $pemagang->email }}</td>
                                    <td class="text-center">
                                        @if($pemagang->pendaftaran && $pemagang->pendaftaran->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($pemagang->pendaftaran && $pemagang->pendaftaran->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($pemagang->pendaftaran && $pemagang->pendaftaran->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-secondary">Belum Daftar</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($pemagang->pendaftaran && $pemagang->pendaftaran->certificate_data)
                                            <span class="badge badge-success">Tersedia</span>
                                            <br>
                                            <small>{{ $pemagang->pendaftaran->certificate_filename }}</small>
                                        @else
                                            <span class="badge badge-secondary">Belum Diunggah</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- Tombol untuk mengunggah sertifikat --}}
                                        @if($pemagang->pendaftaran && $pemagang->pendaftaran->status == 'approved')
                                            <a href="{{ route('staff.sertifikat.showUploadForm', $pemagang->id) }}" class="btn btn-sm btn-primary mb-1">
                                                <i class="fas fa-upload"></i> Unggah
                                            </a>
                                            {{-- Jika sertifikat sudah ada, tambahkan tombol unduh (opsional untuk staf) --}}
                                            @if($pemagang->pendaftaran->certificate_data)
                                                <a href="{{ route('staff.sertifikat.generatePdf', $pemagang->id) }}" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="fas fa-download"></i> Unduh
                                                </a>
                                            @endif
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>Tidak Aktif</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada pemagang yang terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#sertifikatTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
                },
                "columnDefs": [
                    { "orderable": false, "targets": [5] } // Kolom Aksi tidak bisa diurutkan
                ]
            });
        });
    </script>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <style>
        .section-lead {
            margin-bottom: 20px;
        }
        .card-header-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        .card-header-form .form-control {
            margin-bottom: 10px;
        }
        .card-header-form .input-group {
            flex-wrap: nowrap;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: left; /* Default rata kiri */
        }
        .table th:nth-child(1), .table td:nth-child(1) { text-align: center; } /* # */
        .table th:nth-child(4), .table td:nth-child(4), /* Status Pendaftaran */
        .table th:nth-child(5), .table td:nth-child(5), /* Status Sertifikat */
        .table th:nth-child(6), .table td:nth-child(6) { /* Aksi */
            text-align: center;
        }
        .badge {
            font-size: 0.85em;
            padding: .5em .7em;
            border-radius: .25rem;
        }
        .btn-sm {
            padding: .3rem .6rem;
            font-size: .8em;
            margin: 2px;
        }
    </style>
@endpush
