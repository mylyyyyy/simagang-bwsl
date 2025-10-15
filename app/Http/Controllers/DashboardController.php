<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Import Request
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Aktivitas;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function home(Request $request) // Tambahkan Request $request
    {
        // Statistik Pengguna
        $jumlahStaff = User::where('role', 'staff')->count();
        $jumlahPemagang = User::where('role', 'pemagang')->count();

        // Statistik Aktivitas
        $acceptedAktivitasCount = Aktivitas::where('status', 'accepted')->count();
        $declinedAktivitasCount = Aktivitas::where('status', 'declined')->count();
        $pendingAktivitasCount = Aktivitas::where('status', 'pending')->count();

        // To-Do List (Aktivitas Pending untuk Review Admin)
        $adminTodoList = Aktivitas::with('user')
                                ->where('status', 'pending')
                                ->orderBy('created_at', 'desc')
                                ->limit(5) // Batasi jumlah item
                                ->get();

        // Latest Kinerja Harian (Aktivitas terbaru dari semua pemagang)
        // Cek apakah parameter 'showAllKinerja' ada di URL
        $showAllKinerja = $request->query('showAllKinerja');
        $queryKinerja = Aktivitas::with('user')->orderBy('created_at', 'desc');
        if (!$showAllKinerja) {
            $queryKinerja->limit(3); // Batasi 3 kinerja terbaru jika tidak show all
        }
        $adminLatestKinerjaHarian = $queryKinerja->get();

        // Statistik Absensi Hari Ini
        $today = now()->toDateString();
        $hadirTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'hadir')->count();
        $izinTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'izin')->count();
        $sakitTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'sakit')->count();
        $alphaTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'alpha')->count();

        // Riwayat Absensi Terbaru (Menggantikan Latest Projects)
        // Cek apakah parameter 'showAllAbsensi' ada di URL
        $showAllAbsensi = $request->query('showAllAbsensi');
        $queryAbsensi = Absensi::with('user')->orderBy('tanggal', 'desc');
        if (!$showAllAbsensi) {
            $queryAbsensi->limit(5); // Batasi 5 catatan absensi terbaru jika tidak show all
        }
        $latestAbsensiRecords = $queryAbsensi->get();


        return view('dashboard.home', compact(
            'jumlahPemagang',
            'jumlahStaff',
            'acceptedAktivitasCount',
            'declinedAktivitasCount',
            'pendingAktivitasCount',
            'adminTodoList',
            'adminLatestKinerjaHarian',
            'hadirTodayCount',
            'izinTodayCount',
            'sakitTodayCount',
            'alphaTodayCount',
            'latestAbsensiRecords',
            'showAllKinerja', // Kirimkan flag ini ke view
            'showAllAbsensi'  // Kirimkan flag ini ke view
        ));
    }
}