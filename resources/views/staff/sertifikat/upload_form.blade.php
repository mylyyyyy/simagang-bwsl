@extends('layouts.app')

@section('title', 'Unggah Sertifikat')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Unggah Sertifikat</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item"><a href="{{ route('staff.sertifikat.index') }}">Sertifikat</a></div>
            <div class="breadcrumb-item">Unggah</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Unggah Sertifikat untuk {{ $user->name }}</h2>
        <p class="section-lead">
            Unggah file sertifikat (PDF/Gambar) untuk peserta magang ini.
        </p>

        <div class="row">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4>Form Unggah Sertifikat</h4>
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
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible show fade">
                                <div class="alert-body">
                                    <button class="close" data-dismiss="alert">
                                        <span>&times;</span>
                                    </button>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('staff.sertifikat.upload', $user->id) }}" method="POST" id="certificateUploadForm">
                            @csrf
                            <div class="form-group">
                                <label for="certificate_file_input">Pilih File Sertifikat (PDF/Gambar)</label>
                                <input type="file" name="certificate_file_input" id="certificate_file_input" class="form-control-file @error('certificate_file_base64') is-invalid @enderror" accept=".pdf,image/jpeg,image/png,image/gif" required>
                                <small class="form-text text-muted">Max 5MB. Format: PDF, JPG, PNG, GIF.</small>
                                @error('certificate_file_base64')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Pratinjau File</label>
                                <div id="filePreview" class="mt-2 text-center">
                                    @if($pendaftaran->certificate_data)
                                        @php
                                            $base64Data = $pendaftaran->certificate_data;
                                            $fileMimeType = '';
                                            if (preg_match('/^data:([a-zA-Z0-9]+\/[a-zA-Z0-9\-\.]+);base64,/', $base64Data, $matches)) {
                                                $fileMimeType = $matches[1];
                                            } else {
                                                $fileMimeType = 'application/octet-stream'; // Default
                                            }
                                            $isImage = str_starts_with($fileMimeType, 'image/');
                                        @endphp
                                        @if($isImage)
                                            <img src="{{ $base64Data }}" alt="Sertifikat Tersimpan" class="img-thumbnail" style="max-width: 200px;">
                                        @else
                                            <i class="fas fa-file-pdf fa-5x text-danger"></i>
                                            <p class="mt-2">{{ $pendaftaran->certificate_filename }}</p>
                                        @endif
                                        <p class="text-muted mt-1">Sertifikat saat ini</p>
                                    @else
                                        <span class="text-muted">Tidak ada pratinjau file terpilih.</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Hidden input untuk menyimpan Base64 string dan nama file asli --}}
                            <input type="hidden" name="certificate_file_base64" id="certificateFileBase64">
                            <input type="hidden" name="certificate_original_filename" id="certificateOriginalFilename">

                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary">Unggah Sertifikat</button>
                            </div>
                        </form>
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
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('certificate_file_input');
            const fileBase64Input = document.getElementById('certificateFileBase64');
            const originalFilenameInput = document.getElementById('certificateOriginalFilename');
            const filePreview = document.getElementById('filePreview');
            const form = document.getElementById('certificateUploadForm');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const MAX_FILE_SIZE_MB = 5;
                    const MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024;

                    if (file.size > MAX_FILE_SIZE_BYTES) {
                        alert(`Ukuran file melebihi batas ${MAX_FILE_SIZE_MB}MB. Silakan pilih file yang lebih kecil.`);
                        fileInput.value = '';
                        fileBase64Input.value = '';
                        originalFilenameInput.value = '';
                        filePreview.innerHTML = '<span class="text-muted">Tidak ada pratinjau file terpilih.</span>';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const dataUrl = event.target.result; // Ini sudah Data URI (data:mime/type;base64,...)
                        fileBase64Input.value = dataUrl;
                        originalFilenameInput.value = file.name;

                        // Tampilkan pratinjau
                        filePreview.innerHTML = '';
                        if (file.type.startsWith('image/')) {
                            const img = document.createElement('img');
                            img.src = dataUrl;
                            img.classList.add('img-thumbnail');
                            img.style.maxWidth = '200px';
                            filePreview.appendChild(img);
                        } else if (file.type === 'application/pdf') {
                            filePreview.innerHTML = '<i class="fas fa-file-pdf fa-5x text-danger"></i><p class="mt-2">' + file.name + '</p>';
                        } else {
                            filePreview.innerHTML = '<i class="fas fa-file-alt fa-5x text-muted"></i><p class="mt-2">' + file.name + '</p>';
                        }
                    };
                    reader.readAsDataURL(file);
                } else {
                    fileBase64Input.value = '';
                    originalFilenameInput.value = '';
                    filePreview.innerHTML = '<span class="text-muted">Tidak ada pratinjau file terpilih.</span>';
                }
            });
        });
    </script>
@endpush
