@extends('layouts.app')

@section('title', 'Daftar Absensi Pemagang')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Daftar Absensi Pemagang</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Absensi</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Riwayat Absensi Seluruh Pemagang</h2>
        <p class="section-lead">
            Lihat dan kelola catatan absensi harian dari semua peserta magang.
        </p>

        <div class="card shadow-sm">
            <div class="card-header">
                {{-- Form Pencarian --}}
                <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                    <form action="{{ route('staff.absensi.index') }}" method="GET" class="form-inline w-100 w-md-auto">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari nama pemagang..." name="search" value="{{ $search ?? '' }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">Cari</button>
                                @if($search)
                                    <a href="{{ route('staff.absensi.index') }}" class="btn btn-secondary">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if($absensiList->isEmpty())
                    <p class="text-muted">Belum ada data absensi dari pemagang yang cocok dengan pencarian Anda.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="absensiTable">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Nama Pemagang</th>
                                    <th style="width: 15%;">Tanggal</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 15%;">Foto</th>
                                    <th style="width: 25%;">Lokasi (Lat, Long)</th>
                                    <th style="width: 10%;">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($absensiList as $absensi) {{-- Diubah dari @forelse menjadi @foreach --}}
                                    <tr>
                                        <td>{{ $absensi->user->name ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $absensi->tanggal->format('d M Y') }}</td>
                                        <td class="text-center">
                                            @if($absensi->status == 'hadir')
                                                <span class="badge badge-success">Hadir</span>
                                            @elseif($absensi->status == 'izin')
                                                <span class="badge badge-warning">Izin</span>
                                            @elseif($absensi->status == 'sakit')
                                                <span class="badge badge-danger">Sakit</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($absensi->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($absensi->foto_path)
                                                <img src="data:image/jpeg;base64,{{ $absensi->foto_path }}" alt="Foto Absensi" width="80" class="img-thumbnail">
                                            @else
                                                <span class="text-muted">Tidak ada foto</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($absensi->latitude && $absensi->longitude)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $absensi->latitude }},{{ $absensi->longitude }}" target="_blank" class="btn btn-sm btn-info">Lihat Peta</a>
                                                <br>
                                                <small>{{ number_format($absensi->latitude, 6) }}, {{ number_format($absensi->longitude, 6) }}</small>
                                            @else
                                                <span class="text-muted">Lokasi tidak tersedia</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-info btn-detail-absensi"
                                                    data-toggle="modal" data-target="#detailAbsensiModal"
                                                    data-nama-pemagang="{{ $absensi->user->name ?? 'N/A' }}"
                                                    data-tanggal="{{ $absensi->tanggal->format('d M Y') }}"
                                                    data-status="{{ ucfirst($absensi->status) }}"
                                                    data-foto-path="{{ $absensi->foto_path }}"
                                                    data-latitude="{{ $absensi->latitude }}"
                                                    data-longitude="{{ $absensi->longitude }}"
                                                    data-created-at="{{ $absensi->created_at->format('d M Y H:i') }}">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Absensi -->
<div class="modal fade" id="detailAbsensiModal" tabindex="-1" role="dialog" aria-labelledby="detailAbsensiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailAbsensiModalLabel">Detail Absensi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Pemagang:</strong> <span id="modalAbsensiPemagang"></span></p>
                <p><strong>Tanggal:</strong> <span id="modalAbsensiTanggal"></span></p>
                <p><strong>Status:</strong> <span id="modalAbsensiStatus"></span></p>
                <p><strong>Dicatat Pada:</strong> <span id="modalAbsensiCreatedAt"></span></p>
                <div class="form-group">
                    <strong>Foto:</strong>
                    <div id="modalAbsensiFotoPreview" class="mt-2 text-center">
                        <span class="text-muted">Tidak ada foto.</span>
                    </div>
                </div>
                <div class="form-group">
                    <strong>Lokasi:</strong>
                    <div id="modalAbsensiLokasi" class="mt-2 text-center">
                        <span class="text-muted">Lokasi tidak tersedia.</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#absensiTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            },
            "columnDefs": [
                { "orderable": false, "targets": [3, 4, 5] } // Kolom Foto (3), Lokasi (4), Detail (5) tidak bisa diurutkan
            ]
        });

        // --- JavaScript untuk Modal Detail Absensi ---
        $('.btn-detail-absensi').on('click', function() {
            const namaPemagang = $(this).data('nama-pemagang');
            const tanggal = $(this).data('tanggal');
            const status = $(this).data('status');
            const fotoPath = $(this).data('foto-path');
            const latitude = $(this).data('latitude');
            const longitude = $(this).data('longitude');
            const createdAt = $(this).data('created-at');

            $('#modalAbsensiPemagang').text(namaPemagang);
            $('#modalAbsensiTanggal').text(tanggal);
            $('#modalAbsensiStatus').text(status);
            $('#modalAbsensiCreatedAt').text(createdAt);

            const fotoPreviewContainer = $('#modalAbsensiFotoPreview');
            fotoPreviewContainer.html(''); // Bersihkan pratinjau sebelumnya

            if (fotoPath) {
                const imgSrc = fotoPath.startsWith('data:image') ? fotoPath : `data:image/jpeg;base64,${fotoPath}`;

                const img = $('<img>').attr({
                    src: imgSrc,
                    alt: 'Foto Absensi',
                    class: 'img-fluid img-thumbnail',
                    style: 'max-width: 200px; height: auto;'
                });
                fotoPreviewContainer.append(img);
            } else {
                fotoPreviewContainer.html('<span class="text-muted">Tidak ada foto.</span>');
            }

            const lokasiContainer = $('#modalAbsensiLokasi');
            lokasiContainer.html(''); // Bersihkan lokasi sebelumnya
            if (latitude && longitude) {
                const mapLink = $('<a>').attr({
                    href: `https://www.google.com/maps/search/?api=1&query=${latitude},${longitude}`,
                    target: '_blank',
                    class: 'btn btn-sm btn-info'
                }).text('Lihat di Google Maps');
                lokasiContainer.append(mapLink).append('<br>').append(`<small>${latitude}, ${longitude}</small>`);
            } else {
                lokasiContainer.html('<span class="text-muted">Lokasi tidak tersedia.</span>');
            }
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
            text-align: center; /* Default rata tengah */
            padding: 8px; /* Padding default */
        }
        .table th:first-child, .table td:first-child {
            text-align: left; /* Nama Pemagang rata kiri */
        }
        /* Penyesuaian lebar kolom untuk kerapian */
        .table th:nth-child(1), .table td:nth-child(1) { width: 15%; } /* Nama Pemagang */
        .table th:nth-child(2), .table td:nth-child(2) { width: 15%; } /* Tanggal */
        .table th:nth-child(3), .table td:nth-child(3) { width: 10%; } /* Status */
        .table th:nth-child(4), .table td:nth-child(4) { width: 15%; } /* Foto */
        .table th:nth-child(5), .table td:nth-child(5) { width: 25%; } /* Lokasi */
        .table th:nth-child(6), .table td:nth-child(6) { width: 10%; } /* Detail */

        .badge {
            font-size: 0.8em;
            padding: .4em .6em;
        }
        .img-thumbnail {
            max-width: 80px;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
        }
        .btn-sm {
            padding: .25rem .5rem;
            font-size: .75rem;
            line-height: 1.5;
            border-radius: .2rem;
        }
    </style>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>