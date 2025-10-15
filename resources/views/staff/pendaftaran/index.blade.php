@extends('layouts.app')

@section('title', 'ACC Pendaftar Magang')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>ACC Pendaftar Magang</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pendaftaran</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Daftar Pendaftar Magang</h2>
        <p class="section-lead">
            Kelola pendaftaran magang yang masuk, setujui atau tolak aplikasi.
        </p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Data Pendaftar</h4>
                <div class="card-header-form">
                    <form action="{{ route('staff.pendaftaran.index') }}" method="GET">
                        <div class="input-group">
                            <select name="status_filter" class="form-control" onchange="this.form.submit()">
                                <option value="all" {{ (request('status_filter', 'all') == 'all') ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ (request('status_filter') == 'pending') ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ (request('status_filter') == 'approved') ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ (request('status_filter') == 'rejected') ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <input type="text" class="form-control ml-2" placeholder="Cari nama..." name="search" value="{{ request('search') }}">
                            <div class="input-group-btn">
                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body p-0"> {{-- p-0 untuk menghilangkan padding bawaan card-body --}}
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama</th>
                                <th>Asal Pendidikan</th>
                                <th>Jurusan</th>
                                <th>Fokus Kegiatan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $pendaftar)
                                <tr>
                                    <td>{{ $pendaftar->nama }}</td>
                                    <td>{{ $pendaftar->asal_pendidikan }}</td>
                                    <td>{{ $pendaftar->jurusan->nama_jurusan ?? 'N/A' }}</td>
                                    <td>{{ $pendaftar->periode->nama_periode ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        @if($pendaftar->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($pendaftar->status == 'approved')
                                            <span class="badge badge-success">Disetujui</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-info btn-sm detail-btn" 
                                                data-toggle="modal" 
                                                data-target="#detailModal"
                                                data-nama="{{ $pendaftar->nama }}"
                                                data-asal="{{ $pendaftar->asal_pendidikan }}"
                                                data-jurusan="{{ $pendaftar->jurusan->nama_jurusan ?? 'N/A' }}"
                                                data-periode="{{ $pendaftar->periode->nama_periode ?? 'N/A' }}"
                                                data-jk="{{ $pendaftar->jenis_kelamin }}"
                                                data-agama="{{ $pendaftar->agama }}"
                                                data-ttl="{{ $pendaftar->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->format('d F Y') }}"
                                                data-alamat="{{ $pendaftar->alamat }}"
                                                data-nohp="{{ $pendaftar->no_hp }}"
                                                data-lama="{{ $pendaftar->lama_magang }} hari"
                                                data-tgl-daftar="{{ $pendaftar->created_at->format('d M Y, H:i') }}">
                                            Detail
                                        </button>
                                        
                                        @if($pendaftar->status == 'pending')
                                            <form action="{{ route('staff.pendaftaran.acc', $pendaftar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                            </form>
                                            <form action="{{ route('staff.pendaftaran.tolak', $pendaftar->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pendaftar yang sesuai dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- PERBAIKAN: Paginasi diletakkan di dalam card-footer agar rapi --}}
            <div class="card-footer text-right">
                <nav class="d-inline-block">
                    {{-- PERBAIKAN: Memaksa penggunaan style Bootstrap 4 untuk paginasi --}}
                    {{ $pendaftars->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Modal untuk Detail Pendaftar -->
<div class="modal fade" tabindex="-1" role="dialog" id="detailModal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pendaftar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <dl class="row">
                            <dt class="col-sm-5">Nama Lengkap</dt>
                            <dd class="col-sm-7" id="modal-nama"></dd>

                            <dt class="col-sm-5">Jenis Kelamin</dt>
                            <dd class="col-sm-7" id="modal-jk"></dd>

                            <dt class="col-sm-5">TTL</dt>
                            <dd class="col-sm-7" id="modal-ttl"></dd>

                            <dt class="col-sm-5">Agama</dt>
                            <dd class="col-sm-7" id="modal-agama"></dd>

                            <dt class="col-sm-5">No. HP</dt>
                            <dd class="col-sm-7" id="modal-nohp"></dd>

                            <dt class="col-sm-5">Alamat</dt>
                            <dd class="col-sm-7" id="modal-alamat"></dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                         <dl class="row">
                            <dt class="col-sm-5">Asal Pendidikan</dt>
                            <dd class="col-sm-7" id="modal-asal"></dd>
                            
                            <dt class="col-sm-5">Jurusan</dt>
                            <dd class="col-sm-7" id="modal-jurusan"></dd>

                            <dt class="col-sm-5">Fokus Kegiatan</dt>
                            <dd class="col-sm-7" id="modal-periode"></dd>

                            <dt class="col-sm-5">Lama Magang</dt>
                            <dd class="col-sm-7" id="modal-lama"></dd>

                            <dt class="col-sm-5">Tanggal Daftar</dt>
                            <dd class="col-sm-7" id="modal-tgl-daftar"></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Event listener untuk tombol detail
            $('.detail-btn').on('click', function() {
                // Ambil data dari atribut data-*
                var nama = $(this).data('nama');
                var asal = $(this).data('asal');
                var jurusan = $(this).data('jurusan');
                var periode = $(this).data('periode');
                var jk = $(this).data('jk');
                var agama = $(this).data('agama');
                var ttl = $(this).data('ttl');
                var alamat = $(this).data('alamat');
                var nohp = $(this).data('nohp');
                var lama = $(this).data('lama');
                var tglDaftar = $(this).data('tgl-daftar');

                // Isi konten modal dengan data yang diambil
                $('#modal-nama').text(nama);
                $('#modal-asal').text(asal);
                $('#modal-jurusan').text(jurusan);
                $('#modal-periode').text(periode);
                $('#modal-jk').text(jk);
                $('#modal-agama').text(agama);
                $('#modal-ttl').text(ttl);
                $('#modal-alamat').text(alamat);
                $('#modal-nohp').text(nohp);
                $('#modal-lama').text(lama);
                $('#modal-tgl-daftar').text(tglDaftar);
            });
        });
    </script>
@endpush

@push('styles')
    {{-- CSS tidak perlu diubah, Bootstrap sudah cukup --}}
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>