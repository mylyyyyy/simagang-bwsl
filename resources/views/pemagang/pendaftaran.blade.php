@extends('layouts.app')

@section('title', 'Form Pendaftaran Magang')

@section('content')

{{-- Notifikasi Session (Success/Error) tidak berubah --}}
@if(session('success'))
<div style="position: fixed; top: 70px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; max-width: 600px;">
    <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
@endif
@if(session('error'))
<div style="position: fixed; top: 70px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; max-width: 600px;">
    <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
@endif

<section class="section">
    <div class="section-header">
        <h1>Form Pendaftaran Magang</h1>
    </div>

    <div class="section-body">
        <form action="{{ route('pemagang.pendaftaran.submit') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h4>Data Diri Calon Pemagang</h4>
                </div>
                <div class="card-body">
                    {{-- Bagian Data Diri (Nama, JK, Agama, dll) --}}
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ Auth::user()->name }}" readonly>
                    </div>
                    {{-- ... form-group lain untuk data diri (Jenis Kelamin, Agama, Asal Pendidikan, dll) ... --}}
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Agama</label>
                        <select name="agama" class="form-control @error('agama') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Pilih --</option>
                            <option value="Islam" {{ old('agama', $pendaftaran->agama ?? '') == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama', $pendaftaran->agama ?? '') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            <option value="Lainnya" {{ old('agama') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                     <div class="form-group">
                        <label>Asal Pendidikan (Universitas/Sekolah)</label>
                        <input type="text" name="asal_pendidikan" class="form-control @error('asal_pendidikan') is-invalid @enderror" value="{{ old('asal_pendidikan', $pendaftaran->asal_pendidikan ?? '') }}" placeholder="Contoh: Universitas Brawijaya" required>
                        @error('asal_pendidikan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir ?? '') }}" placeholder="Contoh: Jakarta" required>
                        @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir ?? '') }}" required>
                        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required placeholder="Contoh: Jl. Raya Kebon Jeruk No. 10">{{ old('alamat', $pendaftaran->alamat ?? '') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $pendaftaran->no_hp ?? '') }}" placeholder="Contoh: 081234567890" required>
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="lama_magang">Lama Magang (Hari)</label>
                        <input type="number" name="lama_magang" id="lama_magang" class="form-control @error('lama_magang') is-invalid @enderror" value="{{ old('lama_magang', $pendaftaran->lama_magang ?? '') }}" min="1" max="365" required placeholder="Contoh: 30">
                        <small class="form-text text-muted">Masukkan jumlah hari magang (misal: 60 hari untuk 2 bulan).</small>
                        @error('lama_magang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Pilihan Bidang Magang</h4>
                </div>
                <div class="card-body">
                    {{-- LANGKAH 1: Pilih Jurusan --}}
                    <div class="form-group">
                        <label for="jurusan_id">Pilih Jurusan Anda</label>
                        <select id="jurusan_id" name="jurusan_id" class="form-control @error('jurusan_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                                    {{ $jurusan->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jurusan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- LANGKAH 2: Pilih Periode (muncul setelah jurusan dipilih) --}}
                    <div id="periode-section" style="display: none;">
                        <div class="form-group">
                            <label for="periode_id">Pilih Periode Magang yang Tersedia</label>
                            <select name="periode_id" id="periode_id" class="form-control @error('periode_id') is-invalid @enderror">
                                {{-- Options akan diisi oleh JavaScript --}}
                            </select>
                             @error('periode_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="periode-info" class="alert alert-light" style="display: none;">
                            {{-- Info detail periode akan ditampilkan di sini --}}
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Daftar</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
{{-- PERBAIKAN: Menambahkan plugin niceScroll untuk memperbaiki error di console --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>

<script>
$(document).ready(function() {
    // Fungsi untuk mengambil dan menampilkan periode berdasarkan jurusan
    function fetchPeriode(jurusanId) {
        // Sembunyikan dan reset section periode
        $('#periode-section').hide();
        $('#periode_id').empty().append('<option value="">-- Memuat... --</option>');
        $('#periode-info').hide().html('');

        if (!jurusanId) {
            return;
        }

        // AJAX call ke server
        $.ajax({
            url: '/pemagang/pendaftaran/get-periode/' + jurusanId,
            type: 'GET',
            success: function(data) {
                $('#periode_id').empty(); // Kosongkan lagi untuk data baru
                if (data.length > 0) {
                    $('#periode_id').append('<option value="">-- Pilih Periode --</option>');
                    $.each(data, function(index, periode) {
                        $('#periode_id').append(
                            $('<option>', {
                                value: periode.id,
                                text: periode.nama_periode
                            })
                        );
                    });
                    $('#periode-section').slideDown();
                } else {
                    $('#periode_id').append('<option value="">-- Tidak ada periode tersedia --</option>');
                    $('#periode-section').slideDown();
                }
            },
            error: function() {
                alert('Gagal memuat data periode. Silakan coba lagi.');
                $('#periode_id').empty().append('<option value="">-- Gagal memuat --</option>');
                $('#periode-section').slideDown();
            }
        });
    }

    // Event listener untuk dropdown jurusan
    $('#jurusan_id').on('change', function() {
        var jurusanId = $(this).val();
        fetchPeriode(jurusanId);
    });

    // Event listener untuk dropdown periode (untuk menampilkan info)
    $('#periode_id').on('change', function() {
        var selectedPeriodeId = $(this).val();
        // Logika untuk menampilkan info detail bisa ditambahkan di sini jika perlu
        // Misalnya, mengambil tanggal mulai/selesai dari data yang sudah ada
        // Untuk saat ini, nama periode sudah cukup deskriptif.
    });

    // Jika ada data `old('jurusan_id')` saat validasi gagal, trigger change
    if ($('#jurusan_id').val()) {
        fetchPeriode($('#jurusan_id').val());
        // (Opsional) Anda bisa menambahkan kode untuk menyeleksi kembali `old('periode_id')`
    }
});
</script>
@endpush

@push('styles')
{{-- Style tidak berubah --}}
<style>
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
</style>
@endpush

