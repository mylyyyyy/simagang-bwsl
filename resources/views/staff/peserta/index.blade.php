@extends('layouts.app')

@section('title', 'Kelola Pemagang')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kelola Pemagang</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pemagang</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Daftar Peserta Magang</h2>
        <p class="section-lead">
            Kelola data akun dan informasi pendaftaran peserta magang.
        </p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                            {{-- Filter Status dan Tombol Create Pemagang --}}
                            <form action="{{ route('staff.peserta.index') }}" method="GET" class="d-flex align-items-center flex-wrap mb-2 mb-md-0">
                                <div class="form-group mb-0 mr-2">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="all" {{ ($statusFilter ?? 'all') == 'all' ? 'selected' : '' }}>Status</option>
                                        <option value="pending" {{ ($statusFilter ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ ($statusFilter ?? '') == 'approved' ? 'selected' : '' }}>Aktif</option>
                                        <option value="rejected" {{ ($statusFilter ?? '') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>
                                @if(request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                                <a href="{{ route('staff.peserta.create') }}" class="btn btn-primary ml-auto">
                                    <i class="fas fa-plus"></i> Create Pemagang
                                </a>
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

                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <div class="form-inline mb-2 mb-md-0">
                                <label for="entriesSelect" class="mr-2">Show</label>
                                <select id="entriesSelect" class="form-control form-control-sm">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <span class="ml-2">entries</span>
                            </div>
                            <div class="form-inline ml-auto">
                                <label for="searchDataTables" class="mr-2">Search:</label>
                                <input type="search" class="form-control form-control-sm" id="searchDataTables" placeholder="" value="{{ $search ?? '' }}">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="pesertaTable">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">Pemagang</th>
                                        <th style="width: 20%;">Universitas</th>
                                        <th style="width: 15%;">Status Magang</th>
                                        <th style="width: 30%;">Alamat</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pesertas as $peserta)
                                        <tr>
                                            <td class="d-flex align-items-center">
                                                {{-- Menggunakan foto profil dari database atau fallback ke UI Avatars --}}
                                                <img alt="image"
                                                    src="{{ $peserta->profile_picture ? $peserta->profile_picture : 'https://ui-avatars.com/api/?name=' . urlencode($peserta->name) . '&color=7F9CF5&background=EBF4FF' }}"
                                                    class="rounded-circle mr-2 profile-avatar-table" {{-- Tambah kelas baru --}}
                                                    width="35" height="35">
                                                <div class="d-inline-block">{{ $peserta->name }}</div>
                                            </td>
                                            <td>{{ $peserta->pendaftaran->asal_pendidikan ?? '-' }}</td>
                                            <td class="text-center">
                                                @if($peserta->pendaftaran->status ?? '' == 'approved')
                                                    <span class="badge badge-success">Aktif</span>
                                                @elseif($peserta->pendaftaran->status ?? '' == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($peserta->pendaftaran->status ?? '' == 'rejected')
                                                    <span class="badge badge-danger">Ditolak</span>
                                                @else
                                                    <span class="badge badge-secondary">Belum Daftar</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($peserta->pendaftaran->alamat ?? '-', 100) }}</td>
                                            <td class="text-center">
                                                <div class="dropdown d-inline-block">
                                                    <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton_{{ $peserta->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        ...
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        {{-- Tombol Edit Data --}}
                                                        <a class="dropdown-item" href="{{ route('staff.peserta.edit', $peserta->id) }}">
                                                            Edit Data
                                                        </a>
                                                        {{-- Tombol Change Password (memanggil modal) --}}
                                                        <a class="dropdown-item btn-change-password" href="#" data-toggle="modal" data-target="#changePasswordModal" data-user-id="{{ $peserta->id }}" data-user-name="{{ $peserta->name }}">
                                                            Change Password
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        {{-- Tombol Delete --}}
                                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus peserta {{ $peserta->name }} ini? Ini akan menghapus semua data pendaftaran, absensi, aktivitas, dan penilaian terkait.')){ document.getElementById('delete-form-{{ $peserta->id }}').submit(); }">
                                                            Delete
                                                        </a>
                                                        <form id="delete-form-{{ $peserta->id }}" action="{{ route('staff.peserta.destroy', $peserta->id) }}" method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data peserta magang.</td>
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

<!-- Modal Change Password -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="changePasswordForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">Ubah Password <span id="modalUserName"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="modalUserId">
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control @error('password', 'changePassword') is-invalid @enderror" required minlength="8">
                        @error('password', 'changePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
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
            var table = $('#pesertaTable').DataTable({
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
                },
                "columnDefs": [
                    { "orderable": false, "targets": [4] } // Disable sorting for Action column
                ]
            });

            // Sinkronkan input search kustom dengan DataTables
            $('#searchDataTables').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Sinkronkan select entries kustom dengan DataTables
            $('#entriesSelect').on('change', function() {
                table.page.len( $(this).val() ).draw();
            });

            // --- JavaScript untuk Modal Change Password ---
            $('.btn-change-password').on('click', function() {
                const userId = $(this).data('user-id');
                const userName = $(this).data('user-name');
                const formAction = `{{ url('staff/peserta/${userId}/update-password') }}`;

                $('#modalUserId').val(userId);
                $('#modalUserName').text(userName);
                $('#changePasswordForm').attr('action', formAction);

                $('#password').val('');
                $('#password_confirmation').val('');

                $('#changePasswordForm .text-danger').remove();
                $('#changePasswordForm .is-invalid').removeClass('is-invalid');
            });

            @if($errors->hasBag('changePassword'))
                $('#changePasswordModal').modal('show');
            @endif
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
            padding: 12px;
        }
        .table th {
            font-weight: 600;
        }
        .table td:nth-child(3), .table th:nth-child(3) { /* Kolom Status Magang */
            text-align: center;
        }
        .table td:nth-child(5), .table th:nth-child(5) { /* Kolom Action */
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
        /* Avatar styling */
        .profile-avatar-table { /* Kelas baru untuk avatar di tabel */
            width: 35px;
            height: 35px;
            object-fit: cover; /* Memastikan gambar mengisi area tanpa penyok */
            border-radius: 50%; /* Memastikan bentuk bulat */
        }
    </style>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>