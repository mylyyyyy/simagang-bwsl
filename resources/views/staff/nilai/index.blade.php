@extends('layouts.app')

@section('title', 'Penilaian Peserta Magang')

@push('styles')
    {{-- Library CSS untuk DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <style>
        .table-nilai td {
            vertical-align: middle;
        }
        .info-cell {
            line-height: 1.4;
        }
        .score-badge {
            font-size: 1.1rem;
            font-weight: 700;
            padding: .5em .8em;
        }
        .not-assessed {
            font-style: italic;
            color: #6c757d;
        }
        .modal-header {
            background-color: #6777ef;
            color: #fff;
        }
        .modal-header .close {
            color: #fff;
            opacity: 1;
        }
    </style>
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Penilaian Peserta Magang</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('staff.home') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Penilaian</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Daftar Peserta Magang</h2>
        <p class="section-lead">
            Berikan atau perbarui penilaian untuk setiap peserta magang melalui tombol aksi di setiap baris.
        </p>

        <div class="card shadow-sm">
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover table-nilai" id="penilaianTable">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Info Peserta</th>
                                <th>Jurusan</th>
                                <th class="text-center">Nilai Terakhir</th>
                                <th>Komentar Terakhir</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesertas as $peserta)
                                @php
                                    // Ambil penilaian yang sudah ada untuk peserta ini
                                    $existingAssessment = $existingAssessments->get($peserta->id);
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="info-cell">
                                            <div class="font-weight-bold">{{ $peserta->name }}</div>
                                            <div class="text-muted">{{ $peserta->email }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="badge badge-light">{{ $peserta->pendaftaran->jurusan->nama_jurusan ?? 'N/A' }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if($existingAssessment)
                                            <div class="badge badge-primary score-badge">{{ $existingAssessment->nilai }}</div>
                                        @else
                                            <span class="not-assessed">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($existingAssessment && $existingAssessment->komentar)
                                            {{ Str::limit($existingAssessment->komentar, 50) }}
                                        @else
                                            <span class="not-assessed">Belum ada komentar</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm assessment-btn {{ $existingAssessment ? 'btn-warning' : 'btn-primary' }}"
                                                data-toggle="modal"
                                                data-target="#penilaianModal"
                                                data-peserta-id="{{ $peserta->id }}"
                                                data-peserta-name="{{ $peserta->name }}"
                                                data-existing-id="{{ $existingAssessment->id ?? '' }}"
                                                data-existing-nilai="{{ $existingAssessment->nilai ?? '' }}"
                                                data-existing-komentar="{{ $existingAssessment->komentar ?? '' }}"
                                                data-existing-tanggal="{{ $existingAssessment->tanggal_penilaian ?? date('Y-m-d') }}">
                                            <i class="fas {{ $existingAssessment ? 'fa-edit' : 'fa-plus' }}"></i>
                                            {{ $existingAssessment ? 'Edit Nilai' : 'Beri Nilai' }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data peserta magang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal untuk Tambah/Edit Penilaian -->
<div class="modal fade" id="penilaianModal" tabindex="-1" role="dialog" aria-labelledby="penilaianModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="penilaianModalLabel">Form Penilaian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="penilaianForm" method="POST">
                @csrf
                <div id="method-field"></div> {{-- Untuk @method('PUT') --}}
                <div class="modal-body">
                    <div class="form-group">
                        <label>Peserta Magang</label>
                        <input type="text" id="modal_peserta_name" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="modal_nilai">Nilai (Skor 0-10)</label>
                        <select name="nilai" id="modal_nilai" class="form-control" required>
                            <option value="">-- Pilih Nilai --</option>
                            @for ($i = 0; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modal_komentar">Komentar/Feedback (Opsional)</label>
                        <textarea name="komentar" id="modal_komentar" class="form-control" style="height: 100px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="modal_tanggal_penilaian">Tanggal Penilaian</label>
                        <input type="date" name="tanggal_penilaian" id="modal_tanggal_penilaian" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables
            $('#penilaianTable').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" },
                "columnDefs": [{ "targets": [0, 4, 5], "orderable": false, "searchable": false }]
            });

            // Logika saat tombol "Beri/Edit Nilai" diklik
            $('.assessment-btn').on('click', function() {
                const button = $(this);
                const pesertaId = button.data('peserta-id');
                const pesertaName = button.data('peserta-name');
                const existingId = button.data('existing-id');
                const existingNilai = button.data('existing-nilai');
                const existingKomentar = button.data('existing-komentar');
                const existingTanggal = button.data('existing-tanggal');

                const form = $('#penilaianForm');
                const modalLabel = $('#penilaianModalLabel');
                const methodField = $('#method-field');

                // Reset form
                form.trigger('reset');
                methodField.empty();
                
                // Isi field modal
                $('#modal_peserta_name').val(pesertaName);
                $('#modal_nilai').val(existingNilai);
                $('#modal_komentar').val(existingKomentar);
                $('#modal_tanggal_penilaian').val(existingTanggal);

                if (existingId) {
                    // Mode EDIT
                    modalLabel.text('Edit Penilaian untuk ' + pesertaName);
                    // Atur action form untuk update
                    form.attr('action', `/staff/nilai/${existingId}`);
                    // Tambahkan method PUT untuk update
                    methodField.html('@method("PUT")');
                } else {
                    // Mode TAMBAH BARU
                    modalLabel.text('Beri Penilaian untuk ' + pesertaName);
                    // Atur action form untuk store, dan tambahkan user_id
                    form.attr('action', '{{ route("staff.nilai.store") }}');
                    // Tambahkan input hidden untuk user_id
                    if (!form.find('input[name="user_id"]').length) {
                        form.append(`<input type="hidden" name="user_id" value="${pesertaId}">`);
                    } else {
                        form.find('input[name="user_id"]').val(pesertaId);
                    }
                }
            });
        });
    </script>
@endpush