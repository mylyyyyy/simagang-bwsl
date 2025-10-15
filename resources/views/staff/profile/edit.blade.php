@extends('layouts.app')

@section('title', 'Pengaturan Profil Staf')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Pengaturan Profil Staf</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Profil</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Informasi Profil Anda</h2>
        <p class="section-lead">
            Perbarui data akun Anda.
        </p>

        <div class="row">
            <div class="col-12 col-md-8 col-lg-8">
                <div class="card">
                    <form action="{{ route('staff.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        @method('PUT')

                        {{-- Pesan Sukses/Error --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible show fade">
                                <div class="alert-body">
                                    <button class="close" data-dismiss="alert">
                                        <span>&times;</span>
                                    </button>
                                    {{ session('success') }}
                                </div>
                            </div>
                        @endif
                        @if(session('error'))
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

                        {{-- Bagian Informasi Akun --}}
                        <div class="card-header">
                            <h4>Informasi Akun</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="profile_picture_input">Foto Profil</label>
                                <div class="mb-2">
                                    <img id="currentProfilePicture" src="{{ $user->profile_picture ? $user->profile_picture : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=7F9CF5&background=EBF4FF' }}" alt="Foto Profil" class="img-thumbnail rounded-circle" width="100">
                                </div>
                                <input type="file" name="profile_picture_input" id="profile_picture_input" class="form-control-file @error('profile_picture_base64') is-invalid @enderror" accept="image/*">
                                <small class="form-text text-muted">Max 2MB. Format: JPG, PNG, GIF.</small>
                                @error('profile_picture_base64')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="removeProfilePicture" name="remove_profile_picture" value="1">
                                    <label class="form-check-label" for="removeProfilePicture">
                                        Hapus Foto Profil
                                    </label>
                                </div>
                            </div>

                            {{-- HIDDEN INPUT UNTUK BASE64 FOTO PROFIL --}}
                            <input type="hidden" name="profile_picture_base64" id="profile_picture_base64">

                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="Opsional">
                                <small class="form-text text-muted">Nomor telepon pribadi Anda.</small>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                             
                        </div>

                        {{-- Bagian Ganti Password --}}
                        <div class="card-header">
                            <h4>Ganti Password (Opsional)</h4>
                            <small class="text-muted">Isi hanya jika Anda ingin mengubah password.</small>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="current_password">Password Lama</label>
                                <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="new_password">Password Baru</label>
                                <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" minlength="6">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" minlength="6">
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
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
        const profilePictureInput = document.getElementById('profile_picture_input');
        const currentProfilePicture = document.getElementById('currentProfilePicture');
        const hiddenBase64Input = document.getElementById('profile_picture_base64');
        const removeProfilePictureCheckbox = document.getElementById('removeProfilePicture');
        const profileForm = document.getElementById('profileForm');

        currentProfilePicture.dataset.originalSrc = currentProfilePicture.src;

        profilePictureInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const MAX_FILE_SIZE_MB = 2;
                const MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024;

                if (file.size > MAX_FILE_SIZE_BYTES) {
                    alert(`Ukuran file melebihi batas ${MAX_FILE_SIZE_MB}MB. Silakan pilih gambar yang lebih kecil.`);
                    profilePictureInput.value = '';
                    hiddenBase64Input.value = '';
                    currentProfilePicture.src = currentProfilePicture.dataset.originalSrc;
                    removeProfilePictureCheckbox.checked = false;
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(event) {
                    const dataUrl = event.target.result;
                    currentProfilePicture.src = dataUrl;
                    hiddenBase64Input.value = dataUrl;
                    removeProfilePictureCheckbox.checked = false;
                };
                reader.readAsDataURL(file);
            } else {
                currentProfilePicture.src = currentProfilePicture.dataset.originalSrc;
                hiddenBase64Input.value = '';
                removeProfilePictureCheckbox.checked = false;
            }
        });

        removeProfilePictureCheckbox.addEventListener('change', function() {
            if (this.checked) {
                currentProfilePicture.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent('{{ $user->name }}') + '&color=7F9CF5&background=EBF4FF';
                profilePictureInput.value = '';
                hiddenBase64Input.value = '';
            } else {
                if (!profilePictureInput.files[0]) {
                    currentProfilePicture.src = currentProfilePicture.dataset.originalSrc;
                }
            }
        });
    });
</script>
@endpush

@push('styles')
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
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-control {
        border-radius: .25rem;
    }
    .btn {
        border-radius: .25rem;
    }
    .alert {
        border-radius: .25rem;
        font-size: 0.95rem;
    }
    .invalid-feedback {
        font-size: 0.875em;
    }
</style>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>