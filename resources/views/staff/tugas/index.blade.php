@extends('layouts.app')

@section('title', 'Kelola Tugas Mingguan')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kelola Tugas Mingguan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Tugas</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Daftar Tugas Berdasarkan Jurusan</h2>
        <p class="section-lead">
            Klik pada nama jurusan untuk melihat, menambah, atau mengedit daftar tugas.
        </p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Terdapat kesalahan pada input Anda. Silakan periksa kembali di form tambah/edit.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Tugas Jurusan</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary" data-toggle="modal" data-target="#tambahTugasModal">
                                <i class="fas fa-plus"></i> Tambah Tugas Baru
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- PERUBAHAN: Menggunakan Accordion --}}
                        <div id="accordion">
                            @forelse($jurusansWithTugas as $jurusan)
                            <div class="accordion">
                                <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-{{ $jurusan->id }}" aria-expanded="true">
                                    <h4>{{ $jurusan->nama_jurusan }} <span class="badge badge-secondary">{{ $jurusan->tugas->count() }} Tugas</span></h4>
                                </div>
                                <div class="accordion-body collapse" id="panel-body-{{ $jurusan->id }}" data-parent="#accordion">
                                    @if($jurusan->tugas->isEmpty())
                                        <p class="text-muted p-3">Belum ada tugas untuk jurusan ini.</p>
                                    @else
                                        <ul class="list-group list-group-flush">
                                            @foreach($jurusan->tugas as $tugas)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $tugas->nama_tugas }}</strong><br>
                                                    <span class="badge {{ $tugas->tipe_tugas == 'wajib' ? 'badge-primary' : 'badge-info' }}">{{ ucfirst($tugas->tipe_tugas) }}</span>
                                                    <span class="badge badge-light">Minggu ke-{{ $tugas->minggu_ke == 0 ? 'Fleksibel' : $tugas->minggu_ke }}</span>
                                                </div>
                                                <div>
                                                    <button class="btn btn-warning btn-sm edit-btn"
                                                            data-toggle="modal"
                                                            data-target="#editTugasModal"
                                                            data-id="{{ $tugas->id }}"
                                                            data-jurusan-id="{{ $tugas->jurusan_id }}"
                                                            data-nama="{{ $tugas->nama_tugas }}"
                                                            data-tipe="{{ $tugas->tipe_tugas }}"
                                                            data-minggu="{{ $tugas->minggu_ke }}">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </button>
                                                    <form action="{{ route('staff.tugas.destroy', $tugas->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <p class="text-center text-muted">Belum ada data jurusan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah Tugas (Tidak berubah) -->
<div class="modal fade" id="tambahTugasModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('staff.tugas.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tugas Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="jurusan_id">Jurusan</label>
                        <select name="jurusan_id" class="form-control" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_tugas">Nama Tugas</label>
                        <input type="text" name="nama_tugas" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="tipe_tugas">Tipe Tugas</label>
                        <select name="tipe_tugas" class="form-control" required>
                            <option value="wajib">Wajib</option>
                            <option value="tambahan">Tambahan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="minggu_ke">Minggu Ke</label>
                        <input type="number" name="minggu_ke" class="form-control" required min="0">
                        <small class="form-text text-muted">Isi 0 jika tugas ini fleksibel (tambahan).</small>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Tugas (Tidak berubah) -->
<div class="modal fade" id="editTugasModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editTugasForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit-jurusan-id">Jurusan</label>
                        <select id="edit-jurusan-id" name="jurusan_id" class="form-control" required>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit-nama-tugas">Nama Tugas</label>
                        <input id="edit-nama-tugas" type="text" name="nama_tugas" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-tipe-tugas">Tipe Tugas</label>
                        <select id="edit-tipe-tugas" name="tipe_tugas" class="form-control" required>
                            <option value="wajib">Wajib</option>
                            <option value="tambahan">Tambahan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit-minggu-ke">Minggu Ke</label>
                        <input id="edit-minggu-ke" type="number" name="minggu_ke" class="form-control" required min="0">
                        <small class="form-text text-muted">Isi 0 jika tugas ini fleksibel (tambahan).</small>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Event listener untuk tombol edit
    $('.edit-btn').on('click', function() {
        // Ambil data dari atribut data-*
        var id = $(this).data('id');
        var jurusanId = $(this).data('jurusan-id');
        var nama = $(this).data('nama');
        var tipe = $(this).data('tipe');
        var minggu = $(this).data('minggu');

        // Atur action form edit
        var url = '/staff/tugas/' + id;
        $('#editTugasForm').attr('action', url);

        // Isi field di dalam modal edit
        $('#edit-jurusan-id').val(jurusanId);
        $('#edit-nama-tugas').val(nama);
        $('#edit-tipe-tugas').val(tipe);
        $('#edit-minggu-ke').val(minggu);
    });
});
</script>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>