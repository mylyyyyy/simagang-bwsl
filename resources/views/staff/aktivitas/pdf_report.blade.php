<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aktivitas Magang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        h1, h2, h3 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .badge {
            display: inline-block;
            padding: .25em .4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
            color: #fff;
        }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-secondary { background-color: #6c757d; }
        .img-thumbnail {
            border: 1px solid #dee2e6;
            border-radius: .25rem;
            max-width: 50px; /* Lebih kecil untuk laporan */
            height: auto;
            vertical-align: middle;
        }
        .text-muted { color: #6c757d; }
        .text-small { font-size: 0.85em; }
        .filter-info {
            margin-bottom: 15px;
            font-size: 11pt;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Laporan Aktivitas Magang</h1>
    <h2>Periode: {{ \Carbon\Carbon::now()->format('d F Y') }}</h2>

    <div class="filter-info">
        @if($search)
            <strong>Pencarian:</strong> "{{ $search }}"
        @endif
        @if($statusFilter && $statusFilter !== 'all')
            <strong>Status:</strong> {{ ucfirst($statusFilter) }}
        @endif
        @if(!$search && (!$statusFilter || $statusFilter === 'all'))
            <strong>Filter:</strong> Semua Aktivitas
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Pemagang</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>File Pendukung</th>
                <th>Tanggal Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aktivitasToExport as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name ?? 'N/A' }}</td>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ Str::limit($item->deskripsi, 100) }}</td>
                    <td>
                        @if($item->status == 'accepted')
                            <span class="badge badge-success">Accepted</span>
                        @elseif($item->status == 'declined')
                            <span class="badge badge-danger">Declined</span>
                        @else
                            <span class="badge badge-secondary">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if($item->file_pendukung_path)
                            @php
                                $base64Data = $item->file_pendukung_path;
                                $fileMimeType = '';
                                if (preg_match('/^data:([a-zA-Z0-9]+\/[a-zA-Z0-9\-\.]+);base64,/', $base64Data, $matches)) {
                                    $fileMimeType = $matches[1];
                                    $base64DataStripped = substr($base64Data, strlen($matches[0]));
                                } else {
                                    $base64DataStripped = $base64Data;
                                    $fileMimeType = 'image/jpeg'; // Default if no Data URI header
                                }
                                $isImage = str_starts_with($fileMimeType, 'image/');
                                $fileNameForDisplay = 'File'; // Untuk tampilan di PDF

                                if (str_contains($fileMimeType, 'pdf')) $fileNameForDisplay = 'PDF';
                                else if (str_contains($fileMimeType, 'wordprocessingml')) $fileNameForDisplay = 'DOCX';
                                else if (str_contains($fileMimeType, 'msword')) $fileNameForDisplay = 'DOC';
                                else if ($isImage) $fileNameForDisplay = 'Image';
                            @endphp

                            @if($isImage)
                                {{-- Tampilkan gambar langsung jika Base64 adalah gambar --}}
                                <img src="data:{{ $fileMimeType }};base64,{{ $base64DataStripped }}" alt="Foto Pendukung" class="img-thumbnail">
                            @else
                                {{-- Untuk dokumen, hanya tampilkan teks/tipe file --}}
                                {{ $fileNameForDisplay }}
                            @endif
                        @else
                            Tidak ada
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data aktivitas yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 30px;">
        <p>Surabaya, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p>Staf: {{ Auth::user()->name }}</p>
    </div>
</body>
</html>