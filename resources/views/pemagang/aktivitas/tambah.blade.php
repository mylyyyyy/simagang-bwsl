@extends('layouts.app')

@section('title', 'Tambah Aktivitas')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Tambah Aktivitas</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('pemagang.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Tambah Aktivitas</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Form Aktivitas Harian</h2>
        <p class="section-lead">
            Catat aktivitas harian Anda. Pilih tugas berdasarkan jurusan Anda.
        </p>

        <div class="row justify-content-center">
            <div class="col-md-8">
                {{-- Card untuk Form Tambah Aktivitas --}}
                <div class="card shadow-lg rounded-3">
                    <div class="card-header"><h4>Formulir Aktivitas</h4></div>
                    <div class="card-body">
                        {{-- Notifikasi --}}
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        @endif
                        @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible show fade">
                            <div class="alert-body">
                                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                            </div>
                        </div>
                        @endif

                        {{-- Form --}}
                        <form action="{{ route('pemagang.aktivitas.store') }}" method="POST" id="aktivitasForm">
                            @csrf
                            <div class="form-group">
                                <label for="tanggal">Tanggal Aktivitas</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="tugas_id">Nama Aktivitas/Tugas</label>
                                <select name="tugas_id" class="form-control" required>
                                    <option value="">-- Pilih Tugas --</option>
                                    @if(!$tugasWajib->isEmpty())
                                        <optgroup label="Tugas Wajib">
                                            @foreach($tugasWajib as $tugas)
                                                {{-- PERBAIKAN: Menambahkan keterangan minggu pada teks option --}}
                                                <option value="{{ $tugas->id }}" {{ old('tugas_id') == $tugas->id ? 'selected' : '' }}>
                                                    Minggu {{ $tugas->minggu_ke }}: {{ $tugas->nama_tugas }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                    @if(!$tugasTambahan->isEmpty())
                                        <optgroup label="Tugas Tambahan">
                                            @foreach($tugasTambahan as $tugas)
                                                <option value="{{ $tugas->id }}" {{ old('tugas_id') == $tugas->id ? 'selected' : '' }}>{{ $tugas->nama_tugas }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="deskripsi">Deskripsi Detail</label>
                                <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Jelaskan detail aktivitas...">{{ old('deskripsi') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="file_pendukung">File Pendukung (Opsional, Maks 5MB)</label>
                                <input type="file" id="filePendukungInput" class="form-control-file" accept="image/*,.pdf">
                                <div id="filePreview" class="mt-2 text-center"></div>
                            </div>
                            <input type="hidden" name="file_pendukung_base64" id="filePendukungBase64">
                            <button type="submit" class="btn btn-primary btn-block mt-4"><i class="fas fa-save"></i> Simpan Aktivitas</button>
                        </form>
                    </div>
                </div>

                {{-- Card untuk Riwayat Aktivitas --}}
                <div class="card mt-4 shadow-lg rounded-3">
                    <div class="card-header"><h4 class="mb-0"><i class="fas fa-history"></i> Riwayat Aktivitas Anda</h4></div>
                    <div class="card-body">
                        @if($aktivitasList->isEmpty())
                            <div class="alert alert-info text-center py-4"><i class="fas fa-info-circle fa-2x mb-2"></i><p class="mb-0">Belum ada aktivitas yang Anda catat.</p></div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>Aktivitas & Tanggal</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($aktivitasList as $index => $aktivitas)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    {{-- Nama aktivitas di sini akan otomatis menampilkan keterangan minggu --}}
                                                    <div class="font-weight-bold">{{ $aktivitas->nama_aktivitas }}</div>
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($aktivitas->tanggal)->isoFormat('dddd, D MMMM Y') }}</small>
                                                </td>
                                                <td class="text-center">
                                                    @if($aktivitas->status == 'accepted') <span class="badge badge-success"><i class="fas fa-check-circle"></i> Diterima</span>
                                                    @elseif($aktivitas->status == 'declined') <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                                                    @else <span class="badge badge-secondary"><i class="fas fa-clock"></i> Pending</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btn-sm detail-btn" data-toggle="modal" data-target="#detailModal"
                                                            data-nama-aktivitas="{{ $aktivitas->nama_aktivitas }}"
                                                            data-tanggal="{{ \Carbon\Carbon::parse($aktivitas->tanggal)->isoFormat('dddd, D MMMM Y') }}"
                                                            data-deskripsi="{{ $aktivitas->deskripsi }}"
                                                            data-komentar="{{ $aktivitas->komentar_staff ?? 'Belum ada catatan dari staff.' }}"
                                                            data-file-path="{{ $aktivitas->file_pendukung_path }}"
                                                            data-dicatat-pada="{{ $aktivitas->created_at->isoFormat('D MMM Y, HH:mm') }}">
                                                        <i class="fas fa-eye"></i> Detail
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
        </div>
    </div>
</section>

{{-- Modal Detail (Tidak berubah) --}}
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Aktivitas</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <h5 id="modalNamaAktivitas" class="font-weight-bold"></h5>
                <p class="text-muted" id="modalTanggal"></p>
                <hr>
                <h6><strong><i class="fas fa-file-alt"></i> Deskripsi:</strong></h6>
                <p id="modalDeskripsi"></p>
                <h6><strong><i class="fas fa-user-tie"></i> Catatan Staff:</strong></h6>
                <p id="modalKomentar" class="bg-light p-3 rounded"></p>
                <h6><strong><i class="fas fa-paperclip"></i> File Pendukung:</strong></h6>
                <div id="modalFilePreview" class="text-center border p-3 rounded bg-light"></div>
            </div>
            <div class="modal-footer justify-content-between">
                <div><small class="text-muted">Dicatat pada: <span id="modalDicatatPada"></span></small></div>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge { font-size: 0.8rem; padding: 0.4em 0.8em; }
    .table td { vertical-align: middle; }
    #modalFilePreview .img-fluid {
        max-height: 50vh;
        object-fit: contain;
    }
    #modalFilePreview iframe {
        width: 100%;
        height: 70vh;
        border: none;
    }
</style>
@endpush

@push('scripts')
{{-- Script tidak perlu diubah --}}
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('filePendukungInput');
    const fileBase64Input = document.getElementById('filePendukungBase64');
    const filePreview = document.getElementById('filePreview');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const MAX_FILE_SIZE_MB = 5;
            const MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024;
            if (file.size > MAX_FILE_SIZE_BYTES) {
                swal({
                    title: "Ukuran File Terlalu Besar!",
                    text: `Ukuran file maksimal adalah ${MAX_FILE_SIZE_MB} MB.`,
                    icon: "error",
                    button: "Mengerti",
                });
                fileInput.value = '';
                fileBase64Input.value = '';
                filePreview.innerHTML = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(event) {
                fileBase64Input.value = event.target.result;
                filePreview.innerHTML = ''; 
                if (file.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.classList.add('img-thumbnail');
                    img.style.maxWidth = '200px';
                    filePreview.appendChild(img);
                } else {
                    filePreview.innerHTML = `<i class="fas fa-file-alt fa-3x text-muted"></i><p>${file.name}</p>`;
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Script untuk mengisi data modal
    $('.detail-btn').on('click', function() {
        const button = $(this);
        const filePath = button.data('file-path');
        const filePreviewContainer = $('#modalFilePreview');
        
        $('#modalNamaAktivitas').text(button.data('nama-aktivitas'));
        $('#modalTanggal').text(button.data('tanggal'));
        $('#modalDeskripsi').text(button.data('deskripsi'));
        $('#modalKomentar').text(button.data('komentar'));
        $('#modalDicatatPada').text(button.data('dicatat-pada'));
        
        filePreviewContainer.html(''); 

        if (filePath) {
            if (filePath.startsWith('data:image/')) {
                filePreviewContainer.html(`<img src="${filePath}" alt="Pratinjau File" class="img-fluid rounded">`);
            } else if (filePath.startsWith('data:application/pdf')) {
                filePreviewContainer.html(`<iframe src="${filePath}"></iframe>`);
            } else {
                filePreviewContainer.html('<p class="text-muted">Pratinjau tidak tersedia.</p><a href="' + filePath + '" class="btn btn-primary" download="file_pendukung"><i class="fas fa-download"></i> Unduh File</a>');
            }
        } else {
            filePreviewContainer.html('<p class="text-muted">Tidak ada file pendukung yang diunggah.</p>');
        }
    });
});
</script>
@endpush

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>