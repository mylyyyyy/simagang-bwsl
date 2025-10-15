@extends('layouts.app')

@section('title', 'Pilih Peserta untuk Penilaian')

@push('styles')
    {{-- Library CSS untuk DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <style>
        /* Penyesuaian tampilan agar lebih rapi */
        .table-peserta td {
            vertical-align: middle;
        }
        .info-cell {
            line-height: 1.4;
        }
        /* Styling untuk filter agar sejajar dengan search box DataTables */
        .filter-container {
            display: flex;
            align-items: center;
            padding-bottom: 1rem;
        }
        .filter-container label {
            margin-right: 0.5rem;
            font-weight: normal;
        }
        #pesertaTable_filter {
            margin-left: auto;
        }
    </style>
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Pilih Peserta</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Pilih Peserta</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Pemilihan Peserta Magang</h2>
        <p class="section-lead">Gunakan filter dan pencarian untuk menemukan, lalu pilih peserta yang akan diperingkatkan.</p>

        <div class="card shadow-sm">
            <div class="card-body">
                <form id="selectionForm" action="{{ route('staff.penilaian.calculate') }}" method="POST">
                    @csrf
                    @if($interns->isEmpty())
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Tidak ada data peserta magang yang aktif.
                        </div>
                    @else
                        {{-- [DIUBAH] Filter Jurusan dipindah ke atas tabel --}}
                        <div class="filter-container">
                            <label for="jurusanFilter">Filter Jurusan:</label>
                            <select class="form-control form-control-sm" id="jurusanFilter" style="width: 250px;">
                                <option value="">Semua Jurusan</option>
                                @foreach ($jurusans as $jurusan)
                                    <option value="{{ $jurusan->nama_jurusan }}">{{ $jurusan->nama_jurusan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-peserta" id="pesertaTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center" style="width: 5%;">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="selectAll">
                                                <label class="custom-control-label" for="selectAll"></label>
                                            </div>
                                        </th>
                                        <th>Nama Peserta</th>
                                        <th>Jurusan</th>
                                        <th>Asal Pendidikan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($interns as $intern)
                                        <tr>
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input intern-checkbox" name="intern_ids[]" value="{{ $intern->id }}" id="intern-{{ $intern->id }}">
                                                    <label class="custom-control-label" for="intern-{{ $intern->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                {{-- [DIUBAH] Avatar dihilangkan, hanya nama dan email --}}
                                                <div class="info-cell">
                                                    <div class="font-weight-bold">{{ $intern->name }}</div>
                                                    <div class="text-muted">{{ $intern->email }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="badge badge-info">{{ $intern->pendaftaran->jurusan->nama_jurusan ?? 'N/A' }}</div>
                                            </td>
                                            <td>{{ $intern->pendaftaran->asal_pendidikan ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-4">
                             <div class="font-weight-bold" id="selectionCounter">0 Peserta Dipilih</div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-calculator"></i> Lanjutkan & Hitung Peringkat
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
{{-- Library JS untuk DataTables & SweetAlert --}}
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi DataTables
    var table = $('#pesertaTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
        "columnDefs": [{ "targets": 0, "orderable": false, "searchable": false }],
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>', // DOM standar
    });

    // Pindahkan filter jurusan ke dalam wrapper DataTables
    $('.filter-container').appendTo('#pesertaTable_wrapper .row .col-md-6:first-child');

    // [BARU] Logika untuk filter jurusan dengan DataTables API
    $('#jurusanFilter').on('change', function() {
        var jurusan = $(this).val();
        // Kolom ke-2 adalah Jurusan (indeks dimulai dari 0)
        table.column(2).search(jurusan).draw();
    });

    // Logika untuk "Pilih Semua"
    $('#selectAll').on('click', function() {
        var rows = table.rows({ 'search': 'applied' }).nodes();
        $('input[type="checkbox"]', rows).prop('checked', this.checked);
        updateCounter();
    });

    // Logika saat checkbox di setiap baris diubah
    $('#pesertaTable tbody').on('change', 'input[type="checkbox"]', function() {
        updateCounter();
        // Cek jika semua checkbox terpilih untuk update 'selectAll'
        var allChecked = true;
        var rows = table.rows({ 'search': 'applied' }).nodes();
        $('input[type="checkbox"]', rows).each(function(){
            if(!this.checked){
                allChecked = false;
            }
        });
        $('#selectAll').prop('checked', allChecked);
    });
    
    // Fungsi untuk menghitung jumlah yang dipilih
    function updateCounter() {
        var selectedCount = $('.intern-checkbox:checked').length;
        $('#selectionCounter').text(`${selectedCount} Peserta Dipilih`);
    }

    // Validasi form sebelum submit
    $('#selectionForm').on('submit', function(event) {
        var selectedCount = $('.intern-checkbox:checked').length;
        if (selectedCount === 0) {
            event.preventDefault();
            swal({
                title: "Peringatan!",
                text: "Anda harus memilih setidaknya satu peserta magang untuk melanjutkan.",
                icon: "warning",
                button: "Mengerti",
            });
        }
    });
    
    updateCounter();
});
</script>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>