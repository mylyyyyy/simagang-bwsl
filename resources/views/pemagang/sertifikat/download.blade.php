@extends('layouts.app')

@section('title', 'Sertifikat Magang Saya')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Sertifikat Magang Saya</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('pemagang.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Sertifikat</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Status & Unduh Sertifikat</h2>
        <p class="section-lead">
            Lihat status sertifikat magang Anda dan unduh jika sudah tersedia.
        </p>

        <div class="card shadow-sm">
            <div class="card-body text-center">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible show fade" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible show fade" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if($pendaftaran && $pendaftaran->certificate_data && $pendaftaran->certificate_filename)
                    <h4 class="text-success">Sertifikat Anda Sudah Tersedia!</h4>
                    <p class="lead">Selamat, sertifikat magang Anda siap untuk diunduh.</p>
                    <div class="mb-3">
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
                            <img src="{{ $base64Data }}" alt="Pratinjau Sertifikat" class="img-thumbnail" style="max-width: 300px;">
                        @else
                            <i class="fas fa-file-pdf fa-7x text-danger"></i>
                        @endif
                        <p class="mt-2 text-muted">Nama File: {{ $pendaftaran->certificate_filename }}</p>
                    </div>
                    <a href="{{ route('pemagang.sertifikat.download') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-download"></i> Unduh Sertifikat
                    </a>
                @else
                    <h4 class="text-warning">Sertifikat Belum Tersedia</h4>
                    <p class="lead">Sertifikat magang Anda belum diunggah oleh pembimbing. Mohon tunggu atau hubungi staf terkait.</p>
                    <i class="fas fa-hourglass-half fa-5x text-muted my-4"></i>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    {{-- Tidak ada JS kustom yang kompleks di sini --}}
@endpush
