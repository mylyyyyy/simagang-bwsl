<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;
use App\Models\Absensi;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Tugas;
use App\Models\PeriodeAktivitas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class PemagangController extends Controller
{
    // Lokasi Perusahaan
    const COMPANY_LATITUDE = -7.4511017;
    const COMPANY_LONGITUDE = 112.7131761;
    const MAX_DISTANCE_METERS = 20;

    /**
     * Metode untuk menampilkan form tambah aktivitas dan riwayat aktivitas pemagang.
     */
    

    /**
     * Metode untuk menyimpan data aktivitas baru dengan validasi ukuran file.
     */
    public function tambahAktivitas()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if (!$pendaftaran || $pendaftaran->status !== 'approved') {
            return redirect()->route('pemagang.home')->with('error', 'Anda belum diizinkan mengakses halaman aktivitas.');
        }

        $aktivitasList = Aktivitas::where('user_id', auth()->id())
            ->orderByDesc('tanggal')
            ->get();

        $tugasWajib = collect();
        $tugasTambahan = collect();

        if ($pendaftaran->jurusan_id) {
            $tugasWajib = Tugas::where('jurusan_id', $pendaftaran->jurusan_id)
                ->where('tipe_tugas', 'wajib')
                ->orderBy('minggu_ke', 'asc') // Urutkan berdasarkan minggu
                ->get();
            $tugasTambahan = Tugas::where('jurusan_id', $pendaftaran->jurusan_id)
                ->where('tipe_tugas', 'tambahan')
                ->get();
        }

        return view('pemagang.aktivitas.tambah', compact('aktivitasList', 'tugasWajib', 'tugasTambahan'));
    }

    /**
     * Metode untuk menyimpan data aktivitas baru dengan validasi ukuran file.
     */
    public function storeAktivitas(Request $request)
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if (!$pendaftaran || $pendaftaran->status !== 'approved') {
            return redirect()->route('pemagang.home')->with('error', 'Anda tidak diizinkan menyimpan aktivitas.');
        }
        
        try {
            $request->validate([
                'tugas_id' => 'required|exists:tugas,id',
                'deskripsi' => 'required|string|max:1000',
                'tanggal' => 'required|date',
                'file_pendukung_base64' => [
                    'nullable',
                    'string',
                    function ($attribute, $value, $fail) {
                        $maxSize = 15 * 1024 * 1024; // Naikkan batas menjadi 15MB untuk keamanan
                        $base64Data = preg_replace('/^data:.+;base64,/', '', $value);
                        $decodedData = base64_decode($base64Data, true);
                        if ($decodedData === false) {
                            $fail('Format file pendukung tidak valid.');
                            return;
                        }
                        if (strlen($decodedData) > $maxSize) {
                            $fail('Ukuran file pendukung tidak boleh melebihi 15MB.');
                        }
                    },
                ],
            ], [
                'tugas_id.required' => 'Nama aktivitas atau tugas harus dipilih.',
                'deskripsi.required' => 'Deskripsi detail aktivitas harus diisi.',
            ]);

            $tugas = Tugas::find($request->tugas_id);

            $namaAktivitasLengkap = $tugas->nama_tugas;
            if ($tugas->tipe_tugas == 'wajib' && $tugas->minggu_ke > 0) {
                $namaAktivitasLengkap = "Minggu " . $tugas->minggu_ke . ": " . $tugas->nama_tugas;
            }

            Aktivitas::create([
                'user_id' => $user->id,
                'nama_aktivitas' => $namaAktivitasLengkap,
                'deskripsi' => $request->deskripsi,
                'tanggal' => $request->tanggal,
                'status' => 'pending',
                'file_pendukung_path' => $request->input('file_pendukung_base64'),
            ]);

            return redirect()->route('pemagang.aktivitas.tambah')->with('success', 'Aktivitas berhasil ditambahkan dan menunggu persetujuan.');

        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput($request->except('file_pendukung_base64'));
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan aktivitas: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'request_data' => $request->except(['file_pendukung_base64']),
            ]);
            return back()
                ->with('error', 'Terjadi kesalahan pada sistem. Error: ' . $e->getMessage())
                ->withInput($request->except('file_pendukung_base64'));
        }
    }
    /**
     * Metode untuk menampilkan form tambah absensi dan riwayat absensi pemagang.
     *
     * @return \Illuminate\View\View
     */
    public function tambahAbsensi()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if (!$pendaftaran || $pendaftaran->status !== 'approved') {
            return redirect()->route('pemagang.home')->with('error', 'Anda belum diizinkan mengakses halaman absensi.');
        }

        $absensiList = Absensi::where('user_id', auth()->id())
                            ->orderByDesc('tanggal')
                            ->get();

        return view('pemagang.absensi.tambah', compact('absensiList'));
    }

    /**
     * Menyimpan data absensi dengan foto Base64 dan geotag, termasuk validasi jarak.
     * Validasi jarak hanya berlaku untuk status 'hadir'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAbsensi(Request $request)
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if (!$pendaftaran || $pendaftaran->status !== 'approved') {
            return redirect()->route('pemagang.home')->with('error', 'Anda belum diizinkan menyimpan absensi.');
        }

        $status = $request->input('status');

        $rules = [
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit',
            'foto_base64' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ];

        $request->validate($rules);

        try {
            $userLat = (float)$request->latitude;
            $userLon = (float)$request->longitude;

            if ($status === 'hadir') {
                $distance = $this->calculateHaversineDistance(
                    $userLat,
                    $userLon,
                    self::COMPANY_LATITUDE,
                    self::COMPANY_LONGITUDE
                );

                if ($distance > self::MAX_DISTANCE_METERS) {
                    return redirect()->route('pemagang.absensi.tambah')->with('error', 'Anda berada ' . round($distance, 2) . ' meter dari perusahaan. Absensi hanya bisa dilakukan dalam radius ' . self::MAX_DISTANCE_METERS . ' meter.');
                }
            }
            $base64Image = $request->input('foto_base64');

            Absensi::create([
                'user_id' => auth()->id(),
                'tanggal' => $request->tanggal,
                'status' => $request->status,
                'foto_path' => $base64Image,
                'latitude' => $userLat,
                'longitude' => $userLon,
            ]);

            return redirect()->route('pemagang.absensi.tambah')->with('success', 'Absensi berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Error storing absensi: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'request_data' => $request->all(),
                'exception' => $e
            ]);
            return redirect()->route('pemagang.absensi.tambah')->with('error', 'Terjadi kesalahan saat menyimpan absensi: ' . $e->getMessage());
        }
    }

    /**
     * Calculates the distance between two points on Earth using the Haversine formula.
     *
     * @param float $lat1 Latitude of point 1 (in degrees)
     * @param float $lon1 Longitude of point 1 (in degrees)
     * @param float $lat2 Latitude of point 2 (in degrees)
     * @param float $lon2 Longitude of point 2 (in degrees)
     * @return float Distance in meters
     */
    private function calculateHaversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // metres

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - a));

        $distance = $earthRadius * $c; // in metres
        return $distance;
    }

public function showForm()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if ($pendaftaran && $pendaftaran->status !== 'rejected') {
            return redirect()->route('pemagang.home')->with('info', 'Anda sudah mendaftar dan pendaftaran Anda sedang diproses atau sudah disetujui.');
        }

        // HANYA mengambil semua jurusan untuk dropdown pertama
        $jurusans = Jurusan::orderBy('nama_jurusan', 'asc')->get();

        return view('pemagang.pendaftaran', compact('pendaftaran', 'jurusans'));
    }

    /**
     * [METHOD BARU] Mengambil SEMUA periode berdasarkan jurusan_id untuk AJAX request.
     */
    public function getPeriodeByJurusan($jurusan_id)
    {
        // DIUBAH: Menghapus filter tanggal agar semua periode untuk jurusan tersebut ditampilkan
        $periodes = PeriodeAktivitas::where('jurusan_id', $jurusan_id)
                                    ->orderBy('tanggal_mulai', 'asc') // Diurutkan agar periode yang akan datang muncul di bawah
                                    ->get();

        return response()->json($periodes);
    }


    /**
     * Memproses submit form pendaftaran magang.
     */
    public function submitForm(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'asal_pendidikan' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'lama_magang' => 'required|integer|min:1|max:365',
            'jurusan_id' => 'required|exists:jurusans,id', // Validasi jurusan yang dipilih
            'periode_id' => 'required|exists:periode_aktivitas,id', // Validasi periode yang dipilih
        ];

        $request->validate($rules);

        // Cek apakah user sudah pernah mendaftar
        $existing = Pendaftaran::where('user_id', $user->id)->first();
        if ($existing && $existing->status !== 'rejected') {
             return redirect()->route('pemagang.home')->with('error', 'Kamu sudah pernah mendaftar dan pendaftaranmu masih aktif atau sudah disetujui.');
        }
        
        // Jika pendaftaran ditolak, update data lama
        if ($existing && $existing->status === 'rejected') {
            $existing->update([
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'asal_pendidikan' => $request->asal_pendidikan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'lama_magang' => $request->lama_magang,
                'jurusan_id' => $request->jurusan_id,
                'periode_id' => $request->periode_id,
                'status' => 'pending'
            ]);
            return redirect()->route('pemagang.home')->with('success', 'Pendaftaran Anda berhasil disubmit ulang dan menunggu persetujuan.');
        }

        // Buat pendaftaran baru
        Pendaftaran::create([
            'user_id' => $user->id,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'asal_pendidikan' => $request->asal_pendidikan,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'lama_magang' => $request->lama_magang,
            'jurusan_id' => $request->jurusan_id,
            'periode_id' => $request->periode_id,
            'status' => 'pending'
        ]);

        return redirect()->route('pemagang.home')->with('success', 'Pendaftaran berhasil, menunggu persetujuan.');
    }
    /**
     * Metode home() akan menjadi dashboard utama pemagang/pendaftar.
     * Menampilkan dashboard penuh jika pendaftaran sudah approved.
     *
     * @return \Illuminate\View\View
     */
   public function home()
{
    $user = Auth::user();
    $pendaftaran = Pendaftaran::where('user_id', $user->id)->with('jurusan')->first();

    // Jika user belum mendaftar atau pendaftaran belum disetujui,
    // kirim data pendaftaran saja.
    if (!$pendaftaran || $pendaftaran->status !== 'approved') {
        return view('pemagang.home', compact('pendaftaran'));
    }

    // --- Logika untuk Dashboard Penuh (jika pendaftaran approved) ---

    // Statistik Kinerja
    $totalKinerja = Aktivitas::where('user_id', $user->id)->count();
    $acceptedKinerja = Aktivitas::where('user_id', $user->id)->where('status', 'accepted')->count();
    $declinedKinerja = Aktivitas::where('user_id', $user->id)->where('status', 'declined')->count();
    $pendingKinerja = Aktivitas::where('user_id', $user->id)->where('status', 'pending')->count();
    $persentaseKinerja = ($totalKinerja > 0) ? round(($acceptedKinerja / $totalKinerja) * 100) : 0;

    // Statistik Absensi
    $hadirCount = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
    $izinCount = Absensi::where('user_id', $user->id)->where('status', 'izin')->count();
    $sakitCount = Absensi::where('user_id', $user->id)->where('status', 'sakit')->count();
    $alphaCount = Absensi::where('user_id', $user->id)->where('status', 'alpha')->count();
    
    // [BARU] Hitung total absensi yang dianggap masuk (hadir, izin, sakit)
    $totalAbsensiMasuk = $hadirCount + $izinCount + $sakitCount;

    // Total semua record absensi yang ada
    $totalAbsensiRecords = $totalAbsensiMasuk + $alphaCount;
    
    // Ambil lama magang dari pendaftaran
    $lamaMagang = $pendaftaran->lama_magang ?? 0;
    
    // [DIUBAH] Persentase dihitung dari total yang dianggap masuk dibagi lama magang
    $persentaseKehadiran = ($lamaMagang > 0) ? round(($totalAbsensiMasuk / $lamaMagang) * 100) : 0;
    
    // Data untuk To-Do List & Kinerja Terbaru
    $today = now()->toDateString();
    $todoList = Aktivitas::where('user_id', $user->id)
                         ->where('status', 'pending')
                         ->whereDate('tanggal', '>=', $today)
                         ->orderBy('tanggal', 'asc')
                         ->limit(5)
                         ->get();

    $latestKinerjaHarian = Aktivitas::where('user_id', $user->id)
                                    ->orderBy('created_at', 'desc')
                                    ->limit(3)
                                    ->get();

    // Kirim semua variabel ke view
    return view('pemagang.home', compact(
        'pendaftaran',
        'totalKinerja', 'acceptedKinerja', 'declinedKinerja', 'pendingKinerja', 'persentaseKinerja',
        'hadirCount', 'izinCount', 'sakitCount', 'alphaCount',
        'totalAbsensiRecords',
        'totalAbsensiMasuk', // Kirim variabel baru
        'persentaseKehadiran',
        'todoList', 
        'latestKinerjaHarian'
    ));
}
    /**
     * Menampilkan form pengaturan profil untuk user yang sedang login.
     * Termasuk data user dan data pendaftaran.
     *
     * @return \Illuminate\View\View
     */
    public function editProfile()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();
        $jurusans = Jurusan::all(); // Ambil semua jurusan

        return view('pemagang.profile.edit', compact('user', 'pendaftaran', 'jurusans'));
    }

    /**
     * Memproses update data profil user dan data pendaftaran.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
            'profile_picture_base64' => 'nullable|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('profile_picture_base64')) {
            $user->profile_picture = $request->input('profile_picture_base64');
        } else if ($request->has('remove_profile_picture')) {
            $user->profile_picture = null;
        }

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak cocok.'])->withInput();
            }
            $user->password = Hash::make($request->new_password);
        }
        $user->save();

        // Validasi dan Update/Buat data Pendaftaran
        $pendaftaranRules = [
            'jenis_kelamin' => 'required|string',
            'agama' => 'required|string',
            'asal_pendidikan' => 'required|string',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp_pendaftaran' => 'required|string|max:15',
            'lama_magang' => 'required|integer|min:1|max:365',
            'jurusan_id' => 'required|exists:jurusans,id',
        ];

        $request->validate($pendaftaranRules);

        if ($pendaftaran) {
            $pendaftaran->update([
                'nama' => $request->name,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'asal_pendidikan' => $request->asal_pendidikan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp_pendaftaran,
                'lama_magang' => $request->lama_magang,
                'jurusan_id' => $request->jurusan_id,
            ]);
        } else {
            Pendaftaran::create([
                'user_id' => $user->id,
                'nama' => $request->name,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'asal_pendidikan' => $request->asal_pendidikan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp_pendaftaran,
                'lama_magang' => $request->lama_magang,
                'jurusan_id' => $request->jurusan_id,
                'status' => 'approved',
            ]);
        }

        return redirect()->route('pemagang.profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }
}