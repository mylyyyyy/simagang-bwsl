@extends('layouts.app')

@section('title', 'Hasil Perhitungan Penilaian')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Hasil Perhitungan Penilaian</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            {{-- [DIUBAH] Tambah link kembali ke halaman pemilihan --}}
            <div class="breadcrumb-item"><a href="{{ route('staff.penilaian.select') }}">Pilih Peserta</a></div>
            <div class="breadcrumb-item">Hasil Perhitungan</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">SPK Pemagang Terbaik - Metode TOPSIS</h2>
        <p class="section-lead">
            {{-- [DIUBAH] Tampilkan jumlah peserta yang dianalisis --}}
            Analisis peringkat untuk <strong>{{ $interns->count() }} peserta</strong> yang dipilih.
        </p>

        <div class="card">
            <div class="card-header">
                <h4>Hasil Perhitungan</h4>
                <div class="card-header-action">
                     {{-- [BARU] Tombol untuk kembali --}}
                    <a href="{{ route('staff.penilaian.select') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali & Pilih Ulang
                    </a>
                </div>
            </div>
            <div class="card-body">
               
                @if (empty($decisionMatrix))
                
                    <div class="alert alert-info text-center">
                        Belum ada data peserta magang atau penilaian untuk dihitung.
                    </div>
                @else
                    {{-- Navigasi Tabs --}}
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="nilai-matriks-tab" data-toggle="tab" href="#nilai-matriks" role="tab" aria-controls="nilai-matriks" aria-selected="true">Nilai Matriks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="matriks-ternormalisasi-tab" data-toggle="tab" href="#matriks-ternormalisasi" role="tab" aria-controls="matriks-ternormalisasi" aria-selected="false">Nilai Matriks Ternormalisasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="bobot-ternormalisasi-tab" data-toggle="tab" href="#bobot-ternormalisasi" role="tab" aria-controls="bobot-ternormalisasi" aria-selected="false">Nilai Bobot Ternormalisasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="ideal-positif-negatif-tab" data-toggle="tab" href="#ideal-positif-negatif" role="tab" aria-controls="ideal-positif-negatif" aria-selected="false">Matrik Ideal Positif/Negatif</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="jarak-solusi-tab" data-toggle="tab" href="#jarak-solusi" role="tab" aria-controls="jarak-solusi" aria-selected="false">Jarak Solusi Ideal Positif/Negatif</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="nilai-preferensi-tab" data-toggle="tab" href="#nilai-preferensi" role="tab" aria-controls="nilai-preferensi" aria-selected="false">Nilai Preferensi</a>
                        </li>
                    </ul>

                    {{-- Konten Tabs --}}
                    <div class="tab-content" id="myTabContent">
                        {{-- Tab: Nilai Matriks (Decision Matrix) --}}
                        <div class="tab-pane fade show active" id="nilai-matriks" role="tabpanel" aria-labelledby="nilai-matriks-tab">
                            <h5 class="mt-4">Nilai Matriks (X)</h5>
                            {{-- DataTables Controls (Show entries and Search) --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect1" class="mr-2">Show</label>
                                    <select id="entriesSelect1" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables1" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables1" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-nilai-matriks">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>ID Alternatif</th>
                                            <th>Nama Alternatif</th>
                                            @foreach($criterias as $criteria)
                                                <th>{{ $criteria->name_criteria }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($decisionMatrix as $internId => $criteriaData)
                                            @php $intern = $interns->firstWhere('id', $internId); @endphp
                                            @if($intern)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $intern->id }}</td>
                                                    <td>{{ $intern->name }}</td>
                                                    @foreach($criterias as $criteria)
                                                        <td>{{ number_format($criteriaData[$criteria->id] ?? 0, 2) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab: Nilai Matriks Ternormalisasi (Normalized Matrix) --}}
                        <div class="tab-pane fade" id="matriks-ternormalisasi" role="tabpanel" aria-labelledby="matriks-ternormalisasi-tab">
                            <h5 class="mt-4">Normalisasi Matriks Keputusan (R)</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect2" class="mr-2">Show</label>
                                    <select id="entriesSelect2" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables2" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables2" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-matriks-ternormalisasi">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>ID Alternatif</th>
                                            <th>Nama Alternatif</th>
                                            @foreach($criterias as $criteria)
                                                <th>{{ $criteria->name_criteria }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($normalizedMatrix as $internId => $criteriaData)
                                            @php $intern = $interns->firstWhere('id', $internId); @endphp
                                            @if($intern)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $intern->id }}</td>
                                                    <td>{{ $intern->name }}</td>
                                                    @foreach($criterias as $criteria)
                                                        <td>{{ number_format($criteriaData[$criteria->id] ?? 0, 4) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab: Nilai Bobot Ternormalisasi (Weighted Normalized Matrix) --}}
                        <div class="tab-pane fade" id="bobot-ternormalisasi" role="tabpanel" aria-labelledby="bobot-ternormalisasi-tab">
                            <h5 class="mt-4">Normalisasi Terbobot (Y)</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect3" class="mr-2">Show</label>
                                    <select id="entriesSelect3" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables3" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables3" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-bobot-ternormalisasi">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>ID Alternatif</th>
                                            <th>Nama Alternatif</th>
                                            @foreach($criterias as $criteria)
                                                <th>{{ $criteria->name_criteria }} (Bobot: {{ $criteria->weight }})</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($weightedMatrix as $internId => $criteriaData)
                                            @php $intern = $interns->firstWhere('id', $internId); @endphp
                                            @if($intern)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $intern->id }}</td>
                                                    <td>{{ $intern->name }}</td>
                                                    @foreach($criterias as $criteria)
                                                        <td>{{ number_format($criteriaData[$criteria->id] ?? 0, 4) }}</td>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab: Matrik Ideal Positif/Negatif --}}
                        <div class="tab-pane fade" id="ideal-positif-negatif" role="tabpanel" aria-labelledby="ideal-positif-negatif-tab">
                            <h5 class="mt-4">Matrik Solusi Ideal Positif (A+) dan Negatif (A-)</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect4" class="mr-2">Show</label>
                                    <select id="entriesSelect4" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables4" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables4" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-ideal-positif-negatif">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Tipe</th>
                                            @foreach($criterias as $criteria)
                                                <th>{{ $criteria->name_criteria }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>A+ (Ideal Positif)</td>
                                            @foreach($criterias as $criteria)
                                                <td>{{ number_format($aPlus[$criteria->id] ?? 0, 4) }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td>A- (Ideal Negatif)</td>
                                            @foreach($criterias as $criteria)
                                                <td>{{ number_format($aMinus[$criteria->id] ?? 0, 4) }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab: Jarak Solusi Ideal Positif/Negatif --}}
                        <div class="tab-pane fade" id="jarak-solusi" role="tabpanel" aria-labelledby="jarak-solusi-tab">
                            <h5 class="mt-4">Jarak Solusi Ideal Positif (D+) dan Negatif (D-)</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect5" class="mr-2">Show</label>
                                    <select id="entriesSelect5" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables5" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables5" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-jarak-solusi">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>ID Alternatif</th>
                                            <th>Nama Alternatif</th>
                                            <th>D+</th>
                                            <th>D-</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($interns as $intern)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $intern->id }}</td>
                                                <td>{{ $intern->name }}</td>
                                                <td>{{ number_format($dPlus[$intern->id] ?? 0, 4) }}</td>
                                                <td>{{ number_format($dMinus[$intern->id] ?? 0, 4) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab: Nilai Preferensi (Ranking) --}}
                        <div class="tab-pane fade" id="nilai-preferensi" role="tabpanel" aria-labelledby="nilai-preferensi-tab">
                            <h5 class="mt-4">Perhitungan Peringkat (V)</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-inline">
                                    <label for="entriesSelect6" class="mr-2">Show</label>
                                    <select id="entriesSelect6" class="form-control form-control-sm">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span class="ml-2">entries</span>
                                </div>
                                <div class="form-inline ml-auto">
                                    <label for="searchDataTables6" class="mr-2">Search:</label>
                                    <input type="search" class="form-control form-control-sm" id="searchDataTables6" placeholder="">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="table-nilai-preferensi">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Rank</th>
                                            <th>ID Alternatif</th>
                                            <th>Nama Alternatif</th>
                                            <th>Nilai V</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($rankedKi as $internId => $data)
                                            @php $intern = $interns->firstWhere('id', $internId); @endphp
                                            @if($intern)
                                                <tr>
                                                    <td>{{ $data['rank'] }}</td>
                                                    <td>{{ $intern->id }}</td>
                                                    <td>{{ $intern->name }}</td>
                                                    <td>{{ number_format($data['ki_value'], 4) }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables untuk setiap tabel di dalam tab
            // Penting: DataTables harus diinisialisasi setelah tab konten aktif
            // Kita akan inisialisasi semua tabel saat DOM ready, tapi pastikan hanya yang aktif yang terlihat.
            // Atau, inisialisasi saat tab diklik (lebih efisien untuk banyak tab/data)

            // Inisialisasi semua tabel DataTables
            var table1 = $('#table-nilai-matriks').DataTable({
                "dom": 'tip', // Hanya info, tabel, dan pagination. Kontrol search/entries sudah kustom.
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [ { "orderable": false, "targets": [0, 1] } ] // No dan ID Alternatif tidak bisa diurutkan
            });
            var table2 = $('#table-matriks-ternormalisasi').DataTable({
                "dom": 'tip',
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [ { "orderable": false, "targets": [0, 1] } ]
            });
            var table3 = $('#table-bobot-ternormalisasi').DataTable({
                "dom": 'tip',
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [ { "orderable": false, "targets": [0, 1] } ]
            });
            var table4 = $('#table-ideal-positif-negatif').DataTable({
                "dom": 'tip',
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "paging": false, // Biasanya tidak ada pagination untuk A+/A-
                "searching": false, // Biasanya tidak ada search untuk A+/A-
                "info": false, // Biasanya tidak ada info untuk A+/A-
                "columnDefs": [ { "orderable": false, "targets": '_all' } ]
            });
            var table5 = $('#table-jarak-solusi').DataTable({
                "dom": 'tip',
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [ { "orderable": false, "targets": [0, 1] } ]
            });
            var table6 = $('#table-nilai-preferensi').DataTable({
                "dom": 'tip',
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [ { "orderable": false, "targets": [1, 2] } ] // ID Alternatif dan Nama Alternatif tidak diurutkan, Rank diurutkan default
            });

            // Sinkronkan DataTables controls dengan input kustom
            $('#entriesSelect1').on('change', function() { table1.page.len($(this).val()).draw(); });
            $('#searchDataTables1').on('keyup', function() { table1.search(this.value).draw(); });

            $('#entriesSelect2').on('change', function() { table2.page.len($(this).val()).draw(); });
            $('#searchDataTables2').on('keyup', function() { table2.search(this.value).draw(); });

            $('#entriesSelect3').on('change', function() { table3.page.len($(this).val()).draw(); });
            $('#searchDataTables3').on('keyup', function() { table3.search(this.value).draw(); });

            $('#entriesSelect4').on('change', function() { table4.page.len($(this).val()).draw(); });
            $('#searchDataTables4').on('keyup', function() { table4.search(this.value).draw(); });

            $('#entriesSelect5').on('change', function() { table5.page.len($(this).val()).draw(); });
            $('#searchDataTables5').on('keyup', function() { table5.search(this.value).draw(); });

            $('#entriesSelect6').on('change', function() { table6.page.len($(this).val()).draw(); });
            $('#searchDataTables6').on('keyup', function() { table6.search(this.value).draw(); });

            // Trigger DataTables redraw when a tab is shown
            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            });
        });
    </script>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <style>
        .nav-tabs .nav-item .nav-link {
            font-weight: 600;
            color: #6c757d;
        }
        .nav-tabs .nav-item .nav-link.active {
            color: #495057;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }
        .table th:first-child, .table td:first-child, /* No */
        .table th:nth-child(2), .table td:nth-child(2), /* ID Alternatif */
        .table th:nth-child(3), .table td:nth-child(3) { /* Nama Alternatif */
            text-align: left;
        }
        .section-title {
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .section-lead {
            margin-bottom: 20px;
        }
    </style>
@endpush
