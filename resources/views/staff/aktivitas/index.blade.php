@extends('layouts.app')

@section('title', 'Kinerja Harian')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kinerja Harian</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Kinerja</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Riwayat Aktivitas Seluruh Pemagang</h2>
        <p class="section-lead">
            Lihat, kelola, dan berikan catatan pada aktivitas harian pemagang.
        </p>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg rounded-3">
                    <div class="card-header py-3">
                        <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                            <form action="{{ route('staff.aktivitas.index') }}" method="GET" class="form-inline mb-2 mb-md-0">
                                <div class="form-group mb-0 mr-2">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="all" {{ (request('status', 'all') == 'all') ? 'selected' : '' }}>All Status</option>
                                        <option value="pending" {{ (request('status') == 'pending') ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ (request('status') == 'accepted') ? 'selected' : '' }}>Accepted</option>
                                        <option value="declined" {{ (request('status') == 'declined') ? 'selected' : '' }}>Declined</option>
                                    </select>
                                </div>
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                            </form>
                            <a href="{{ route('staff.aktivitas.exportPdf', ['search' => request('search'), 'status' => request('status')]) }}" class="btn btn-primary ml-auto">
                                <i class="fas fa-file-pdf"></i> Cetak Kinerja (PDF)
                            </a>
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
                            <table class="table table-striped table-hover" id="activitiesTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 15%;">Pemagang</th>
                                        <th style="width: 25%;">Tasks</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 15%;">Komentar Staff</th>
                                        <th style="width: 15%;">File Pendukung</th>
                                        <th style="width: 10%;">Date</th>
                                        <th style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($aktivitas as $item)
                                        <tr>
                                            <td>{{ $item->user->name ?? 'User Tidak Ditemukan' }}</td>
                                            <td>
                                                <strong>{{ $item->nama_aktivitas }}</strong>
                                                <p class="text-muted mb-0 text-wrap">{{ Str::limit($item->deskripsi, 100) }}</p>
                                            </td>
                                            <td class="text-center">
                                                @if($item->status == 'pending')
                                                    <button type="button" class="btn btn-sm btn-success mb-1 btn-action-aktivitas"
                                                            data-id="{{ $item->id }}" data-status="accepted"
                                                            data-komentar="{{ $item->komentar_staff }}"
                                                            data-toggle="modal" data-target="#actionAktivitasModal">Accept</button>
                                                    <button type="button" class="btn btn-sm btn-danger btn-action-aktivitas"
                                                            data-id="{{ $item->id }}" data-status="declined"
                                                            data-komentar="{{ $item->komentar_staff }}"
                                                            data-toggle="modal" data-target="#actionAktivitasModal">Decline</button>
                                                @elseif($item->status == 'accepted')
                                                    <span class="badge badge-success py-2 px-3">Accepted</span>
                                                @elseif($item->status == 'declined')
                                                    <span class="badge badge-danger py-2 px-3">Declined</span>
                                                @else
                                                    <span class="badge badge-secondary py-2 px-3">Unknown Status</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($item->komentar_staff ?? '-', 50) }}</td>
                                            <td class="text-center">
                                                @if($item->file_pendukung_path)
                                                    @php
                                                        $base64Data = $item->file_pendukung_path;
                                                        $fileMimeType = '';
                                                        if (preg_match('/^data:([a-zA-Z0-9]+\/[a-zA-Z0-9\-\.]+);base64,/', $base64Data, $matches)) {
                                                            $fileMimeType = $matches[1];
                                                        } else {
                                                            $fileMimeType = 'application/octet-stream';
                                                        }
                                                        $isImage = str_starts_with($fileMimeType, 'image/');
                                                        $fileNameForDownload = $item->file_pendukung_path;
                                                        if ($item->file_pendukung_path) {
                                                            if (str_contains($fileMimeType, 'pdf')) $fileNameForDownload = 'document.pdf';
                                                            else if (str_contains($fileMimeType, 'wordprocessingml')) $fileNameForDownload = 'document.docx';
                                                            else if (str_contains($fileMimeType, 'msword')) $fileNameForDownload = 'document.doc';
                                                            else if (str_contains($fileMimeType, 'jpeg')) $fileNameForDownload = 'image.jpeg';
                                                            else if (str_contains($fileMimeType, 'png')) $fileNameForDownload = 'image.png';
                                                            else if (str_contains($fileMimeType, 'gif')) $fileNameForDownload = 'image.gif';
                                                            else $fileNameForDownload = 'file.bin';
                                                        }
                                                    @endphp

                                                    @if($isImage)
                                                        <a href="{{ $base64Data }}" target="_blank">
                                                            <img src="{{ $base64Data }}" alt="File Pendukung" class="img-thumbnail img-fluid">
                                                        </a>
                                                    @else
                                                        <a href="{{ $base64Data }}" download="{{ $fileNameForDownload }}">
                                                            <i class="fas fa-file-alt"></i> Unduh File
                                                        </a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-primary mb-1 btn-detail-aktivitas"
                                                        data-toggle="modal" data-target="#detailAktivitasModal"
                                                        data-nama-pemagang="{{ $item->user->name ?? 'N/A' }}"
                                                        data-nama-aktivitas="{{ $item->nama_aktivitas }}"
                                                        data-deskripsi="{{ $item->deskripsi }}"
                                                        data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}"
                                                        data-status="{{ ucfirst($item->status) }}"
                                                        data-komentar-staff="{{ $item->komentar_staff ?? '-' }}"
                                                        data-file-pendukung-path="{{ $item->file_pendukung_path }}"
                                                        data-created-at="{{ $item->created_at->format('d M Y H:i') }}">
                                                    <i class="fas fa-eye"></i> Detail
                                                </button>
                                                {{-- Tombol Edit Catatan --}}
                                                <button type="button" class="btn btn-sm btn-secondary btn-edit-komentar"
                                                        data-id="{{ $item->id }}"
                                                        data-komentar="{{ $item->komentar_staff }}"
                                                        data-toggle="modal" data-target="#editKomentarModal">
                                                    <i class="fas fa-comment-dots"></i> Edit Catatan
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <div class="alert alert-info text-center py-4 mb-0">
                                                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                                                    <p class="mb-0">Tidak ada data aktivitas yang tersedia.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Aksi Aktivitas (Accept/Decline dengan Komentar) -->
<div class="modal fade" id="actionAktivitasModal" tabindex="-1" role="dialog" aria-labelledby="actionAktivitasModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="actionAktivitasModalLabel"><i class="fas fa-clipboard-check mr-2"></i> Konfirmasi Aksi Aktivitas</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="actionAktivitasForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="aktivitas_id" id="modalAktivitasId">
                    <input type="hidden" name="status_action" id="modalStatusAction">
                    <p>Anda akan <strong id="actionText"></strong> aktivitas ini. Berikan catatan jika diperlukan.</p>
                    <div class="form-group">
                        <label for="komentar_staff_modal">Catatan/Komentar Staff (Opsional)</label>
                        <textarea name="komentar_staff" id="komentar_staff_modal" class="form-control" rows="3" placeholder="Misal: 'Sesuai standar' atau 'Perlu revisi pada bagian X'"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="confirmActionButton">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Komentar Aktivitas -->
<div class="modal fade" id="editKomentarModal" tabindex="-1" role="dialog" aria-labelledby="editKomentarModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-info text-white"> {{-- Warna header berbeda --}}
                <h5 class="modal-title" id="editKomentarModalLabel"><i class="fas fa-edit mr-2"></i> Edit Catatan Aktivitas</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editKomentarForm" method="POST">
                @csrf
                @method('PUT') {{-- Menggunakan PUT untuk update --}}
                <div class="modal-body">
                    <input type="hidden" name="aktivitas_id" id="editKomentarAktivitasId">
                    <div class="form-group">
                        <label for="edit_komentar_staff_modal">Catatan/Komentar Staff</label>
                        <textarea name="komentar_staff" id="edit_komentar_staff_modal" class="form-control" rows="3" placeholder="Misal: 'Sesuai standar' atau 'Perlu revisi pada bagian X'"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Detail Aktivitas -->
<div class="modal fade" id="detailAktivitasModal" tabindex="-1" role="dialog" aria-labelledby="detailAktivitasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="detailAktivitasModalLabel"><i class="fas fa-info-circle mr-2"></i> Detail Aktivitas</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Pemagang:</strong> <span id="modalPemagang" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Nama Aktivitas:</strong> <span id="modalNamaAktivitas" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Deskripsi:</strong> <span id="modalDeskripsi" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Tanggal Aktivitas:</strong> <span id="modalTanggalAktivitas" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Status:</strong> <span id="modalStatus" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Catatan Staff:</strong> <span id="modalKomentarStaff" class="font-weight-normal"></span></p>
                        <p class="mb-2"><strong>Dicatat Pada:</strong> <span id="modalCreatedAt" class="font-weight-normal"></span></p>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <strong class="d-block mb-1">File Pendukung:</strong>
                            <div id="modalFilePendukungPreview" class="text-center border p-2 rounded bg-light">
                                <span class="text-muted">Tidak ada file.</span>
                            </div>
                        </div>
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
        $('#activitiesTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 2, 3, 4, 6] }
            ],
            "pagingType": "simple_numbers"
        });

        $('#searchDataTables').on('keyup', function() {
            $('#activitiesTable').DataTable().search(this.value).draw();
        });

        $('#entriesSelect').on('change', function() {
            $('#activitiesTable').DataTable().page.len( $(this).val() ).draw();
        });

        // --- JavaScript untuk Modal Aksi Aktivitas (Accept/Decline) ---
        $('.btn-action-aktivitas').on('click', function() {
            const aktivitasId = $(this).data('id');
            const statusAction = $(this).data('status');
            const komentarStaff = $(this).data('komentar');

            $('#modalAktivitasId').val(aktivitasId);
            $('#modalStatusAction').val(statusAction);
            $('#actionText').text(statusAction === 'accepted' ? 'menyetujui' : 'menolak');
            $('#komentar_staff_modal').val(komentarStaff);

            // Set action form modal
            const formActionUrl = `{{ url('staff/aktivitas/${aktivitasId}/update-status/${statusAction}') }}`;
            $('#actionAktivitasForm').attr('action', formActionUrl);
        });

        // --- JavaScript untuk Modal Edit Komentar Aktivitas ---
        $('.btn-edit-komentar').on('click', function() {
            const aktivitasId = $(this).data('id');
            const komentarStaff = $(this).data('komentar'); // Ambil komentar yang sudah ada

            $('#editKomentarAktivitasId').val(aktivitasId);
            $('#edit_komentar_staff_modal').val(komentarStaff);

            // Set action form modal
            const formActionUrl = `{{ url('staff/aktivitas/${aktivitasId}/update-comment') }}`;
            $('#editKomentarForm').attr('action', formActionUrl);
        });


        // --- JavaScript untuk Modal Detail Aktivitas ---
        $('.btn-detail-aktivitas').on('click', function() {
            const namaPemagang = $(this).data('nama-pemagang');
            const namaAktivitas = $(this).data('nama-aktivitas');
            const deskripsi = $(this).data('deskripsi');
            const tanggalAktivitas = $(this).data('tanggal');
            const statusAktivitas = $(this).data('status');
            const komentarStaff = $(this).data('komentar-staff');
            const filePendukungPath = $(this).data('file-pendukung-path');
            const createdAt = $(this).data('created-at');

            $('#modalPemagang').text(namaPemagang);
            $('#modalNamaAktivitas').text(namaAktivitas);
            $('#modalDeskripsi').text(deskripsi);
            $('#modalTanggalAktivitas').text(tanggalAktivitas);
            $('#modalStatus').text(statusAktivitas);
            $('#modalKomentarStaff').text(komentarStaff);
            $('#modalCreatedAt').text(createdAt);

            const filePreviewContainer = $('#modalFilePendukungPreview');
            filePreviewContainer.html('');

            if (filePendukungPath) {
                let fileMimeType = '';
                let base64DataStripped = filePendukungPath;

                const match = filePendukungPath.match(/^data:([a-zA-Z0-9]+\/[a-zA-Z0-9\-\.]+);base64,(.*)$/);
                if (match && match[1] && match[2]) {
                    fileMimeType = match[1];
                    base64DataStripped = match[2];
                } else {
                    if (base64DataStripped.startsWith('/9j/') || base64DataStripped.startsWith('iVBORw0KGgo')) {
                         fileMimeType = 'image/jpeg';
                    } else if (base64DataStripped.startsWith('JVBERi')) {
                         fileMimeType = 'application/pdf';
                    } else if (base64DataStripped.startsWith('UEsDBBQ')) {
                         fileMimeType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    } else {
                         fileMimeType = 'application/octet-stream';
                    }
                }

                const isImage = fileMimeType.startsWith('image/');

                if (isImage) {
                    const img = $('<img>').attr({
                        src: `data:${fileMimeType};base64,${base64DataStripped}`,
                        alt: 'File Pendukung',
                        class: 'img-fluid img-thumbnail',
                        style: 'max-width: 200px; height: auto; border: none; margin: 0 auto;'
                    });
                    const downloadLink = $('<a>').attr({
                        href: `data:${fileMimeType};base64,${base64DataStripped}`,
                        download: 'file_pendukung_gambar.jpg',
                        class: 'btn btn-sm btn-link mt-2'
                    }).html('<i class="fas fa-download"></i> Unduh Gambar');
                    filePreviewContainer.append(img).append('<br>').append(downloadLink);
                } else {
                    let fileNameForDownload = 'file_pendukung_dokumen';
                    let iconClass = 'fas fa-file-alt';

                    if (fileMimeType.includes('pdf')) {
                        fileNameForDownload += '.pdf';
                        iconClass = 'fas fa-file-pdf text-danger';
                    } else if (fileMimeType.includes('wordprocessingml')) {
                        fileNameForDownload += '.docx';
                        iconClass = 'fas fa-file-word text-primary';
                    } else if (fileMimeType.includes('msword')) {
                        fileNameForDownload += '.doc';
                        iconClass = 'fas fa-file-word text-primary';
                    } else {
                        fileNameForDownload += '.bin';
                    }

                    const downloadLink = $('<a>').attr({
                        href: `data:${fileMimeType};base64,${base64DataStripped}`,
                        download: fileNameForDownload,
                        class: 'btn btn-info'
                    }).html(`<i class="${iconClass} mr-2"></i> Unduh File`);
                    filePreviewContainer.append(downloadLink);
                }
            } else {
                filePreviewContainer.html('<span class="text-muted">Tidak ada file.</span>');
            }
        });
    });
</script>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .section-lead {
            margin-bottom: 20px;
        }
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
            padding: 1.25rem;
        }
        .card-body {
            padding: 1.25rem;
        }
        .card-header-form .form-control {
            margin-bottom: 0;
        }
        .card-header-form .input-group {
            flex-wrap: nowrap;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: left;
            padding: 12px;
        }
        .table th {
            font-weight: 600;
        }
        .table th:nth-child(1), .table td:nth-child(1) { width: 15%; }
        .table th:nth-child(2), .table td:nth-child(2) { width: 25%; }
        .table th:nth-child(3), .table td:nth-child(3) { width: 10%; text-align: center; }
        .table th:nth-child(4), .table td:nth-child(4) { width: 15%; }
        .table th:nth-child(5), .table td:nth-child(5) { width: 15%; text-align: center; }
        .table th:nth-child(6), .table td:nth-child(6) { width: 10%; text-align: center; }
        .table th:nth-child(7), .table td:nth-child(7) { width: 10%; text-align: center; }

        .badge {
            font-size: 0.85em;
            padding: .5em .7em;
            border-radius: .25rem;
        }
        .img-thumbnail {
            max-width: 80px;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
        }
        .btn-sm {
            padding: .3rem .6rem;
            font-size: .8em;
            margin: 2px;
        }
        .modal-content.rounded-3 {
            border-radius: 0.5rem !important;
        }
        .modal-header.bg-primary {
            background-color: #007bff !important;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        .modal-header .close {
            opacity: 1;
        }
        .modal-body strong {
            color: #343a40;
        }
        .modal-body .font-weight-normal {
            font-weight: normal !important;
            color: #6c757d;
        }
        .modal-body .border {
            border-color: #ced4da !important;
        }
        .modal-body .rounded {
            border-radius: 0.25rem !important;
        }
        .modal-body .bg-light {
            background-color: #f8f9fa !important;
        }
    </style>
@endpush
