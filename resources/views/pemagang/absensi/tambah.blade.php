@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
<div class="container mt-4">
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
</div>

<section class="section">
    <div class="section-header">
        <h1>Tambah Absensi</h1>
    </div>

    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4 class="mb-0">Form Absensi Pemagang</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('pemagang.absensi.store') }}" method="POST" id="absensiForm">
                            @csrf

                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="status">Status Absensi</label>
                                <select name="status" id="statusSelect" class="form-control" required>
                                    <option value="" disabled selected>-- Pilih Status --</option>
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                </select>
                            </div>

                            <div class="form-group" id="fotoGeotagGroup">
                                <label for="foto" id="fotoLabel">Ambil Foto Geotag</label>
                                <input type="file" id="fotoInput" class="form-control-file" accept="image/*" capture="user" required>
                                <div class="mt-2 text-center">
                                    <video id="videoPreview" width="320" height="240" autoplay style="display:none;"></video>
                                    <canvas id="canvas" width="320" height="240" style="border:1px solid #ccc; display:none;"></canvas>
                                    <img id="imagePreview" src="#" alt="Pratinjau Foto" style="display:none; max-width:100%; height:auto;">
                                </div>
                                <small class="form-text text-muted" id="geoInfo">Mencari lokasi...</small>
                                <div id="locationError" class="text-danger small mt-1" style="display:none;"></div>
                            </div>

                            <input type="hidden" name="foto_base64" id="fotoBase64">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">

                            <button type="submit" class="btn btn-primary btn-block mt-4" id="submitBtn" disabled>
                                <i class="fas fa-save"></i> Simpan Absensi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h4 class="mb-0">Riwayat Absensi</h4>
        </div>
        <div class="card-body">
            @if($absensiList->isEmpty())
                <p class="text-muted">Belum ada data absensi.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($absensiList as $absensi)
                                <tr>
                                    <td>{{ $absensi->tanggal->format('d M Y') }}</td>
                                    <td>{{ ucfirst($absensi->status) }}</td>
                                    <td>
                                        @if($absensi->foto_path)
                                            <img src="data:image/jpeg;base64,{{ $absensi->foto_path }}" alt="Foto Absensi" width="60">
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($absensi->latitude && $absensi->longitude)
                                            <a href="https://www.google.com/maps/search/?api=1&query={{ $absensi->latitude }},{{ $absensi->longitude }}" target="_blank">Lihat Peta</a>
                                            <br>
                                            <small>{{ $absensi->latitude }}, {{ $absensi->longitude }}</small>
                                        @else
                                            <span class="text-muted">Lokasi tidak tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('statusSelect');
        const fotoInput = document.getElementById('fotoInput');
        const fotoLabel = document.getElementById('fotoLabel');
        const fotoGeotagGroup = document.getElementById('fotoGeotagGroup');
        const fotoBase64Input = document.getElementById('fotoBase64');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const submitBtn = document.getElementById('submitBtn');
        const geoInfo = document.getElementById('geoInfo');
        const locationError = document.getElementById('locationError');
        const videoPreview = document.getElementById('videoPreview');
        const canvas = document.getElementById('canvas');
        const imagePreview = document.getElementById('imagePreview');
        const context = canvas.getContext('2d');

        // Lokasi Perusahaan (BAWASLU Kabupaten Sidoarjo)
        const COMPANY_LAT = -7.4511017;
        const COMPANY_LON = 112.7131761;
        const MAX_DISTANCE_METERS = 20;

        let isPhotoTaken = false;
        let isLocationObtained = false; // Lokasi berhasil didapat (apapun statusnya)
        let isLocationValidForHadir = false; // Lokasi valid hanya jika status 'hadir' dan dalam radius
        let currentStatus = statusSelect.value;

        // Function to update submit button state
        function updateSubmitButton() {
            if (currentStatus === 'hadir') {
                submitBtn.disabled = !(isPhotoTaken && isLocationObtained && isLocationValidForHadir);
            } else { // izin atau sakit
                submitBtn.disabled = !(isPhotoTaken && isLocationObtained); // Tetap butuh foto dan lokasi diambil
            }
        }

        // Fungsi untuk menghitung jarak antara dua koordinat (Haversine formula)
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3; // metres
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lon2 - lon1) * Math.PI / 180;

            const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                      Math.cos(φ1) * Math.cos(φ2) *
                      Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

            const d = R * c; // in metres
            return d;
        }

        // --- Geolokasi ---
        function getLocation() {
            if (navigator.geolocation) {
                geoInfo.textContent = 'Mencari lokasi...';
                locationError.style.display = 'none';
                navigator.geolocation.getCurrentPosition(showPosition, showError, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            } else {
                geoInfo.textContent = 'Geolocation tidak didukung oleh browser ini.';
                locationError.textContent = 'Geolocation tidak didukung. Absensi tidak dapat dilakukan.';
                locationError.style.display = 'block';
                isLocationObtained = false; // Gagal mendapatkan lokasi
                isLocationValidForHadir = false; // Tidak valid untuk hadir
                updateSubmitButton();
            }
        }

        function showPosition(position) {
            const userLat = position.coords.latitude;
            const userLon = position.coords.longitude;

            latitudeInput.value = userLat;
            longitudeInput.value = userLon;
            isLocationObtained = true; // Lokasi berhasil didapat

            if (currentStatus === 'hadir') {
                const distance = calculateDistance(userLat, userLon, COMPANY_LAT, COMPANY_LON);
                if (distance <= MAX_DISTANCE_METERS) {
                    geoInfo.textContent = `Lokasi ditemukan: ${userLat.toFixed(6)}, ${userLon.toFixed(6)} (Jarak: ${distance.toFixed(2)} meter)`;
                    locationError.style.display = 'none';
                    isLocationValidForHadir = true;
                } else {
                    geoInfo.textContent = `Lokasi ditemukan: ${userLat.toFixed(6)}, ${userLon.toFixed(6)}`;
                    locationError.textContent = `Anda berada ${distance.toFixed(2)} meter dari perusahaan. Absensi hanya bisa dilakukan dalam radius ${MAX_DISTANCE_METERS} meter.`;
                    locationError.style.display = 'block';
                    isLocationValidForHadir = false;
                }
            } else { // Izin atau Sakit
                geoInfo.textContent = `Lokasi Anda telah diambil: ${userLat.toFixed(6)}, ${userLon.toFixed(6)}`;
                locationError.style.display = 'none';
                isLocationValidForHadir = true; // Anggap valid karena jarak tidak relevan
            }
            updateSubmitButton();
        }

        function showError(error) {
            let message = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message = "Pengguna menolak permintaan Geolocation. Izinkan lokasi untuk absen.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    message = "Informasi lokasi tidak tersedia.";
                    break;
                case error.TIMEOUT:
                    message = "Waktu permintaan lokasi habis. Coba lagi.";
                    break;
                case error.UNKNOWN_ERROR:
                    message = "Terjadi kesalahan tidak dikenal.";
                    break;
            }
            geoInfo.textContent = `Error lokasi: ${message}`;
            locationError.textContent = `Gagal mendapatkan lokasi: ${message}`;
            locationError.style.display = 'block';
            isLocationObtained = false; // Gagal mendapatkan lokasi
            isLocationValidForHadir = false; // Tidak valid untuk hadir
            updateSubmitButton();
            console.error("Geolocation Error: ", error);
        }

        // --- Pengambilan dan Konversi Foto ---
        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        const maxWidth = 320;
                        const maxHeight = 240;
                        let width = img.width;
                        let height = img.height;

                        if (width > height) {
                            if (width > maxWidth) {
                                height *= maxWidth / width;
                                width = maxWidth;
                            }
                        } else {
                            if (height > maxHeight) {
                                width *= maxHeight / height;
                                height = maxHeight;
                            }
                        }

                        canvas.width = width;
                        canvas.height = height;
                        context.drawImage(img, 0, 0, width, height);

                        const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
                        fotoBase64Input.value = dataUrl.split(',')[1];
                        isPhotoTaken = true;
                        updateSubmitButton();

                        imagePreview.src = dataUrl;
                        imagePreview.style.display = 'block';
                        videoPreview.style.display = 'none';
                        canvas.style.display = 'none';
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                isPhotoTaken = false;
                updateSubmitButton();
                imagePreview.style.display = 'none';
                videoPreview.style.display = 'none';
                canvas.style.display = 'none';
            }
        });

        // --- Event Listener untuk Perubahan Status Absensi ---
        statusSelect.addEventListener('change', function() {
            currentStatus = this.value;

            // Reset status lokasi dan foto saat status berubah
            isPhotoTaken = false;
            fotoInput.value = ''; // Clear file input
            fotoBase64Input.value = '';
            imagePreview.style.display = 'none';
            videoPreview.style.display = 'none';
            canvas.style.display = 'none';

            isLocationObtained = false; // Reset status lokasi
            isLocationValidForHadir = false; // Reset validasi lokasi

            if (currentStatus === 'hadir') {
                fotoLabel.textContent = 'Ambil Foto Geotag';
                fotoInput.setAttribute('required', 'required');
                fotoInput.setAttribute('capture', 'user');
                geoInfo.style.display = 'block';
                locationError.style.display = 'block'; // Pastikan error div terlihat untuk pesan jarak
                latitudeInput.setAttribute('required', 'required');
                longitudeInput.setAttribute('required', 'required');
            } else { // Izin atau Sakit
                fotoLabel.textContent = 'Upload Foto Surat Izin/Sakit';
                fotoInput.setAttribute('required', 'required');
                fotoInput.removeAttribute('capture');
                geoInfo.textContent = 'Lokasi Anda akan diambil, dan foto surat akan diupload.';
                geoInfo.style.display = 'block';
                locationError.style.display = 'none'; // Sembunyikan error jarak
                latitudeInput.setAttribute('required', 'required'); // Tetap required untuk dikirim ke DB
                longitudeInput.setAttribute('required', 'required'); // Tetap required untuk dikirim ke DB
            }
            getLocation(); // Selalu panggil getLocation() untuk mendapatkan lokasi terkini
            updateSubmitButton();
        });

        // Inisialisasi awal saat halaman dimuat
        // Panggil event listener secara manual untuk mengatur tampilan awal
        statusSelect.dispatchEvent(new Event('change'));
    });
</script>
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>