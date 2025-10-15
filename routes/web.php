<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PemagangController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PenilaianPemagangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileStaffController; // Pastikan ini diimpor

// Rute Autentikasi (Login, Register, Logout)
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Grup rute yang memerlukan autentikasi untuk semua role
Route::middleware(['auth'])->group(function () {

    // Rute Fallback / Dashboard Utama Setelah Login (berdasarkan role)
    Route::get('/home', function () {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.home');
        } elseif ($user->role === 'staff') {
            return redirect()->route('staff.home');
        } elseif ($user->role === 'pendaftar') {
            return redirect()->route('pemagang.pendaftaran.form');
        } elseif ($user->role === 'pemagang') {
            return redirect()->route('pemagang.home');
        }
        Auth::logout();
        return redirect()->route('login')->with('error', 'Role pengguna tidak dikenali.');
    })->name('home');


    // =================================================================================================================
    // Rute untuk Admin
    // =================================================================================================================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'home'])->name('dashboard.home');

        // Kelola Data Staff (Admin)
        Route::prefix('users/staff')->name('users.staff.')->group(function () {
            Route::get('/', [UserController::class, 'kelolaStaff'])->name('index');
            Route::get('/create', [UserController::class, 'createStaff'])->name('create');
            Route::post('/', [UserController::class, 'storeStaff'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'editStaff'])->name('edit');
            Route::put('/{id}', [UserController::class, 'updateStaff'])->name('update');
            Route::delete('/{id}', [UserController::class, 'destroyStaff'])->name('destroy');
        });

        // Kelola Data Pemagang (Admin)
        Route::prefix('users/pemagang')->name('users.pemagang.')->group(function () {
            Route::get('/', [UserController::class, 'kelolaPemagang'])->name('index');
            Route::get('/create', [UserController::class, 'createPemagang'])->name('create');
            Route::post('/', [UserController::class, 'storePemagang'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'editPemagang'])->name('edit');
            Route::put('/{id}', [UserController::class, 'updatePemagang'])->name('update');
            Route::delete('/{id}', [UserController::class, 'destroyPemagang'])->name('destroy');
        });
    });


    // =================================================================================================================
    // Rute untuk Staff (Pembimbing)
    // =================================================================================================================
    Route::middleware(['role:staff'])->prefix('staff')->group(function () {
        Route::get('/home', [StaffController::class, 'home'])->name('staff.home');
Route::get('/tugas', [StaffController::class, 'indexTugas'])->name('staff.tugas.index');
    Route::post('/tugas', [StaffController::class, 'storeTugas'])->name('staff.tugas.store');
    Route::put('/tugas/{tugas}', [StaffController::class, 'updateTugas'])->name('staff.tugas.update');
    Route::delete('/tugas/{tugas}', [StaffController::class, 'destroyTugas'])->name('staff.tugas.destroy');
        // Pendaftaran (Registration) Management
        Route::get('/pendaftaran', [StaffController::class, 'indexPendaftaran'])->name('staff.pendaftaran.index');
        Route::post('/pendaftaran/{id}/acc', [StaffController::class, 'accPendaftaran'])->name('staff.pendaftaran.acc');
        Route::post('/pendaftaran/{id}/tolak', [StaffController::class, 'tolakPendaftaran'])->name('staff.pendaftaran.tolak');

        // Peserta Magang (Intern Participant) Management - CRUD
        Route::get('/peserta', [StaffController::class, 'indexPeserta'])->name('staff.peserta.index');
        Route::get('/peserta/create', [StaffController::class, 'createPeserta'])->name('staff.peserta.create');
        Route::post('/peserta', [StaffController::class, 'storePeserta'])->name('staff.peserta.store');
        Route::get('/peserta/{id}/edit', [StaffController::class, 'editPeserta'])->name('staff.peserta.edit');
        Route::put('/peserta/{id}', [StaffController::class, 'updatePeserta'])->name('staff.peserta.update');
        Route::put('/peserta/{id}/update-password', [StaffController::class, 'updatePesertaPassword'])->name('staff.peserta.updatePassword');
        Route::delete('/peserta/{id}', [StaffController::class, 'destroyPeserta'])->name('staff.peserta.destroy');

        // Aktivitas (Activity) Management
        Route::get('/aktivitas', [StaffController::class, 'indexAktivitas'])->name('staff.aktivitas.index');
        // Rute untuk update status (dengan komentar)
        Route::post('/aktivitas/{aktivitas}/update-status/{status}', [StaffController::class, 'updateAktivitasStatus'])->name('staff.aktivitas.updateStatus');
        // Rute BARU untuk update komentar saja
        Route::put('/aktivitas/{aktivitas}/update-comment', [StaffController::class, 'updateAktivitasComment'])->name('staff.aktivitas.updateComment');
        Route::get('/aktivitas/export/pdf', [StaffController::class, 'exportAktivitasPdf'])->name('staff.aktivitas.exportPdf');
        Route::get('/aktivitas/{aktivitas}/edit', [StaffController::class, 'editAktivitas'])->name('staff.aktivitas.edit');
        Route::delete('/aktivitas/{aktivitas}', [StaffController::class, 'destroyAktivitas'])->name('staff.aktivitas.destroy');
        // Absensi (Attendance) Management
        Route::get('/absensi', [StaffController::class, 'indexAbsensi'])->name('staff.absensi.index');

        // Penilaian (Assessment) Management - Input Nilai (1 nilai per peserta)
        Route::get('/nilai', [StaffController::class, 'indexNilai'])->name('staff.nilai.index');
        Route::post('/nilai', [StaffController::class, 'storeNilai'])->name('staff.nilai.store');
        Route::put('/nilai/{penilaian}', [StaffController::class, 'updateNilai'])->name('staff.nilai.update');
        Route::delete('/nilai/{penilaian}', [StaffController::class, 'destroyNilai'])->name('staff.nilai.destroy');

      Route::get('/staff/penilaian', [App\Http\Controllers\PenilaianPemagangController::class, 'showSelectionForm'])->name('staff.penilaian.select');
Route::post('/staff/penilaian/calculate', [App\Http\Controllers\PenilaianPemagangController::class, 'calculateTopsis'])->name('staff.penilaian.calculate');
        // Sertifikat (Staff) - Menggunakan SertifikatController
        Route::prefix('sertifikat')->name('staff.sertifikat.')->group(function () {
            Route::get('/', [SertifikatController::class, 'index'])->name('index');
            Route::get('/upload/{user}', [SertifikatController::class, 'showUploadForm'])->name('showUploadForm');
            Route::post('/upload/{user}', [SertifikatController::class, 'uploadCertificate'])->name('upload');
            Route::get('/generate/{user}', [SertifikatController::class, 'generatePdf'])->name('generatePdf');
        });

        // Pengaturan Profil Staff - Menggunakan ProfileStaffController
        Route::prefix('profile')->name('staff.profile.')->group(function () {
            Route::get('/edit', [ProfileStaffController::class, 'edit'])->name('edit');
            Route::put('/', [ProfileStaffController::class, 'update'])->name('update');
        });
    });


    // =================================================================================================================
    // Rute untuk Pemagang (dan Pendaftar)
    // =================================================================================================================
    Route::middleware(['role:pendaftar,pemagang'])->prefix('pemagang')->group(function () {
        Route::get('/home', [PemagangController::class, 'home'])->name('pemagang.home');
        Route::get('/pendaftaran', [PemagangController::class, 'showForm'])->name('pemagang.pendaftaran.form');
        Route::post('/pendaftaran', [PemagangController::class, 'submitForm'])->name('pemagang.pendaftaran.submit');
Route::get('/pendaftaran/get-periode/{jurusan_id}', [PemagangController::class, 'getPeriodeByJurusan'])->name('pemagang.getPeriode');
        // Rute Pengaturan Profil
        Route::get('/profile/edit', [PemagangController::class, 'editProfile'])->name('pemagang.profile.edit');
        Route::put('/profile', [PemagangController::class, 'updateProfile'])->name('pemagang.profile.update');


        // Rute ini hanya bisa diakses oleh user dengan role 'pemagang' (setelah pendaftaran di-approve)
        Route::middleware(['role:pemagang'])->group(function () {
            Route::get('/aktivitas/tambah', [PemagangController::class, 'tambahAktivitas'])->name('pemagang.aktivitas.tambah');
            Route::post('/aktivitas/store', [PemagangController::class, 'storeAktivitas'])->name('pemagang.aktivitas.store');
            Route::get('/absensi/tambah', [PemagangController::class, 'tambahAbsensi'])->name('pemagang.absensi.tambah');
            Route::post('/absensi/store', [PemagangController::class, 'storeAbsensi'])->name('pemagang.absensi.store');
            // Rute Sertifikat untuk Pemagang
            Route::get('/sertifikat', [SertifikatController::class, 'showMyCertificate'])->name('pemagang.sertifikat.showMy');
            Route::get('/sertifikat/download', [SertifikatController::class, 'downloadCertificate'])->name('pemagang.sertifikat.download');
        });
    });

});