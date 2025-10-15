<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\Aktivitas;
use App\Models\Penilaian;
use App\Models\Absensi;
use App\Models\Jurusan;
use App\Models\Tugas; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Dompdf\Dompdf;
use Dompdf\Options;



class StaffController extends Controller
{
    /**
     * Display the staff dashboard.
     *
     * @return \Illuminate\View\View
     */
    // app/Http/Controllers/StaffController.php

public function home()
{
    // Statistik Pengguna
    $jumlahStaff = User::where('role', 'staff')->count();
    $jumlahPemagang = User::where('role', 'pemagang')->count();

    // [DIUBAH] Nama variabel disesuaikan dengan view
    $acceptedAktivitasCount = Aktivitas::where('status', 'accepted')->count();
    $declinedAktivitasCount = Aktivitas::where('status', 'declined')->count();
    $pendingAktivitasCount = Aktivitas::where('status', 'pending')->count();

    // [DIUBAH] Nama variabel disesuaikan dengan view
    $adminTodoList = Aktivitas::where('status', 'pending')
        ->with('user') // Eager load untuk performa lebih baik
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    // [DIUBAH] Nama variabel disesuaikan dengan view
    $adminLatestKinerjaHarian = Aktivitas::with('user')
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();

    // [BARU] Menambahkan logika untuk statistik absensi yang hilang
    $today = now()->toDateString();
    $hadirTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'hadir')->count();
    $izinTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'izin')->count();
    $sakitTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'sakit')->count();
    $alphaTodayCount = Absensi::whereDate('tanggal', $today)->where('status', 'alpha')->count();

    // [BARU] Menambahkan data untuk riwayat absensi terbaru
    $latestAbsensiRecords = Absensi::with('user')
        ->orderBy('tanggal', 'desc')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    // Kirim semua variabel yang dibutuhkan ke view
    return view('staff.home', compact(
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
        'latestAbsensiRecords'
    ));
}

   /**
     * Display a listing of Pendaftaran (Registrations).
     * Menampilkan jurusan dan periode pendaftar.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function indexPendaftaran(Request $request)
    {
        $statusFilter = $request->query('status_filter', 'all');
        $search = $request->query('search');

        // DIUBAH: Eager load relasi jurusan DAN periode untuk efisiensi
        $query = Pendaftaran::with(['jurusan', 'periode'])->orderBy('created_at', 'desc');

        // Terapkan filter status
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        // Terapkan filter pencarian nama
        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $pendaftars = $query->paginate(10); // Menggunakan paginasi agar lebih rapi

        return view('staff.pendaftaran.index', compact('pendaftars', 'statusFilter', 'search'));
    }

    /**
     * Approve a Pendaftaran.
     * Mengubah role user menjadi 'pemagang' dan mempertahankan jurusan yang dipilih.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function accPendaftaran($id)
    {
        $pendaftar = Pendaftaran::findOrFail($id);
        $pendaftar->status = 'approved';
        $pendaftar->save();

        // UBAH ROLE USER TERKAIT MENJADI 'pemagang'
        $user = User::find($pendaftar->user_id);
        if ($user && $user->role === 'pendaftar') {
            $user->role = 'pemagang'; // Set role ke 'pemagang'
            $user->save();
            return back()->with('success', 'Pendaftaran disetujui dan role pengguna diubah menjadi pemagang.');
        }

        return back()->with('success', 'Pendaftaran disetujui.');
    }

    /**
     * Reject a Pendaftaran.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function tolakPendaftaran($id)
    {
        $pendaftar = Pendaftaran::findOrFail($id);
        $pendaftar->status = 'rejected';
        $pendaftar->save();

        return back()->with('success', 'Pendaftaran ditolak.');
    }

    /**
     * Display a listing of Peserta Magang (Intern Participants).
     * Menampilkan jurusan peserta.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function indexPeserta(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status');

        // Eager load relasi pendaftaran dan jurusan di dalamnya
        $query = User::where('role', '!=', 'admin')
                     ->where('role', '!=', 'staff')
                     ->with('pendaftaran.jurusan');

        // Filter berdasarkan nama pemagang atau universitas (asal_pendidikan)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhereHas('pendaftaran', function ($pq) use ($search) {
                      $pq->where('asal_pendidikan', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('pendaftaran.jurusan', function ($jq) use ($search) {
                      $jq->where('nama_jurusan', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter berdasarkan status pendaftaran
        if ($statusFilter && $statusFilter !== 'all') {
            $query->whereHas('pendaftaran', function ($pq) use ($statusFilter) {
                $pq->where('status', $statusFilter);
            });
        }

        $pesertas = $query->orderBy('name', 'asc')->get();

        return view('staff.peserta.index', compact('pesertas', 'search', 'statusFilter'));
    }

    /**
     * Show the form for creating a new Peserta Magang.
     *
     * @return \Illuminate\View\View
     */
    public function createPeserta()
    {
        $jurusans = Jurusan::all();
        return view('staff.peserta.create', compact('jurusans'));
    }

    /**
     * Store a newly created Peserta Magang in storage.
     * Role user akan diset berdasarkan jurusan yang dipilih.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storePeserta(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'jenis_kelamin' => 'nullable|string',
            'agama' => 'nullable|string',
            'asal_pendidikan' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'lama_magang' => 'nullable|integer|min:1|max:365',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $jurusan = Jurusan::find($request->jurusan_id);
        $roleBasedOnJurusan = $jurusan ? strtolower($jurusan->nama_jurusan) : 'pemagang';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $roleBasedOnJurusan,
            'phone' => $request->phone,
            'bio' => $request->bio,
        ]);

        Pendaftaran::create([
            'user_id' => $user->id,
            'nama' => $request->name,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'asal_pendidikan' => $request->asal_pendidikan,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'lama_magang' => $request->lama_magang,
            'jurusan_id' => $request->jurusan_id,
            'status' => 'approved',
        ]);

        return redirect()->route('staff.peserta.index')->with('success', 'Peserta magang berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified Peserta Magang.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function editPeserta($id)
    {
        $peserta = User::where('role', '!=', 'admin')->where('role', '!=', 'staff')->findOrFail($id);
        $pendaftaran = $peserta->pendaftaran;
        $jurusans = Jurusan::all();
        return view('staff.peserta.edit', compact('peserta', 'pendaftaran', 'jurusans'));
    }

    /**
     * Update the specified Peserta Magang in storage (excluding password).
     * Role user akan diupdate jika jurusan berubah.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePeserta(Request $request, $id)
    {
        $peserta = User::where('role', '!=', 'admin')->where('role', '!=', 'staff')->findOrFail($id);
        $pendaftaran = $peserta->pendaftaran;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($peserta->id),
            ],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'jenis_kelamin' => 'nullable|string',
            'agama' => 'nullable|string',
            'asal_pendidikan' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'lama_magang' => 'nullable|integer|min:1|max:365',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $jurusan = Jurusan::find($request->jurusan_id);
        $roleBasedOnJurusan = $jurusan ? strtolower($jurusan->nama_jurusan) : 'pemagang';

        $peserta->name = $request->name;
        $peserta->email = $request->email;
        $peserta->phone = $request->phone;
        $peserta->bio = $request->bio;
        $peserta->role = $roleBasedOnJurusan; // Update role berdasarkan jurusan
        $peserta->save();

        if ($pendaftaran) {
            $pendaftaran->update([
                'nama' => $request->name,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'asal_pendidikan' => $request->asal_pendidikan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'lama_magang' => $request->lama_magang,
                'jurusan_id' => $request->jurusan_id,
            ]);
        } else {
            Pendaftaran::create([
                'user_id' => $peserta->id,
                'nama' => $request->name,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'asal_pendidikan' => $request->asal_pendidikan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'lama_magang' => $request->lama_magang,
                'jurusan_id' => $request->jurusan_id,
                'status' => 'approved',
            ]);
        }

        return redirect()->route('staff.peserta.index')->with('success', 'Data peserta magang berhasil diperbarui.');
    }

    /**
     * Update only the password for a specific Peserta Magang.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePesertaPassword(Request $request, $id)
    {
        $peserta = User::where('role', '!=', 'admin')->where('role', '!=', 'staff')->findOrFail($id);

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [], [
            'password' => 'Password Baru',
            'password_confirmation' => 'Konfirmasi Password Baru',
        ]);

        $peserta->password = Hash::make($request->password);
        $peserta->save();

        return redirect()->route('staff.peserta.index')->with('success', 'Password peserta magang berhasil diperbarui.');
    }

    /**
     * Remove the specified Peserta Magang from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyPeserta($id)
    {
        if ($peserta->pendaftaran) {
            $peserta->pendaftaran->delete();
        }
        $peserta->delete();

        return redirect()->route('staff.peserta.index')->with('success', 'Peserta magang berhasil dihapus.');
    }

    /**
     * Display a listing of Aktivitas (Activities).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function indexAktivitas(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status');

        $query = Aktivitas::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_aktivitas', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $aktivitas = $query->orderBy('tanggal', 'desc')->get();

        return view('staff.aktivitas.index', compact('aktivitas', 'search', 'statusFilter'));
    }

   /**
     * Update the status of a specific activity.
     * Menambahkan komentar staf saat update status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Aktivitas  $aktivitas
     * @param  string  $status
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAktivitasStatus(Request $request, Aktivitas $aktivitas, $status)
    {
        $request->validate([
            'komentar_staff' => 'nullable|string|max:500',
        ]);

        if (!in_array($status, ['accepted', 'declined'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        $aktivitas->status = $status;
        $aktivitas->komentar_staff = $request->komentar_staff;
        $aktivitas->save();

        return back()->with('success', 'Status aktivitas berhasil diperbarui menjadi ' . ucfirst($status) . '.');
    }

    /**
     * Update only the staff comment for a specific activity.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Aktivitas  $aktivitas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAktivitasComment(Request $request, Aktivitas $aktivitas)
    {
        $request->validate([
            'komentar_staff' => 'nullable|string|max:500', // Validasi komentar staf
        ]);

        $aktivitas->komentar_staff = $request->komentar_staff; // Simpan komentar staf
        $aktivitas->save();

        return back()->with('success', 'Catatan staf berhasil diperbarui untuk aktivitas ini.');
    }

    /**
     * Export filtered activities to PDF.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportAktivitasPdf(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status');

        $query = Aktivitas::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_aktivitas', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $aktivitasToExport = $query->orderBy('tanggal', 'desc')->get();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $html = view('staff.aktivitas.pdf_report', compact('aktivitasToExport', 'search', 'statusFilter'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream('laporan_aktivitas_magang_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Edit an activity.
     *
     * @param  \App\Models\Aktivitas  $aktivitas
     * @return \Illuminate\View\View
     */
    public function editAktivitas(Aktivitas $aktivitas)
    {
        return view('staff.aktivitas.edit', compact('aktivitas'));
    }

    /**
     * Delete an activity.
     *
     * @param  \App\Models\Aktivitas  $aktivitas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyAktivitas(Aktivitas $aktivitas)
    {
        $aktivitas->delete();
        return back()->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Display a listing of Absensi (Attendance) for Staff.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function indexAbsensi(Request $request)
    {
        $search = $request->query('search');

        $query = Absensi::with('user');

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $absensiList = $query->orderBy('tanggal', 'desc')->get();

        return view('staff.absensi.index', compact('absensiList', 'search'));
    }

    /**
     * Display the assessment input form and existing assessments.
     *
     * @return \Illuminate\View\View
     */
   // app/Http/Controllers/StaffController.php

public function indexNilai()
{
    // [DIUBAH] Nama variabel $interns diubah menjadi $pesertas agar konsisten
    $pesertas = User::where('role', '!=', 'admin')
                    ->where('role', '!=', 'staff')
                    ->orderBy('name', 'asc')
                    ->get();

    $existingAssessments = Penilaian::where('staff_id', Auth::id())
                                    ->get()
                                    ->keyBy('user_id');

    $penilaianList = Penilaian::with(['user', 'staff'])
                            ->orderBy('tanggal_penilaian', 'desc')
                            ->get();

    // Sekarang compact() akan berhasil menemukan variabel $pesertas
    return view('staff.nilai.index', compact('pesertas', 'existingAssessments', 'penilaianList'));
}

   /**
 * Menyimpan atau memperbarui penilaian tunggal yang dikirim dari modal.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\RedirectResponse
 */
public function storeNilai(Request $request)
{
    // [DIUBAH] Validasi untuk satu entri dari modal, bukan array
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'nilai' => 'required|integer|min:0|max:10', // Sesuaikan dengan dropdown 0-10
        'komentar' => 'nullable|string|max:1000',
        'tanggal_penilaian' => 'required|date',
    ]);

    // [DIUBAH] Logika updateOrCreate untuk satu data, bukan looping
    // Ini akan membuat data baru jika belum ada, atau memperbaruinya jika sudah ada.
    Penilaian::updateOrCreate(
        [
            // Kunci untuk mencari: kombinasi user_id dan staff_id
            'user_id' => $request->user_id,
            'staff_id' => Auth::id(),
        ],
        [
            // Nilai yang akan diisi atau diperbarui
            'nilai' => $request->nilai,
            'komentar' => $request->komentar,
            'tanggal_penilaian' => $request->tanggal_penilaian,
        ]
    );

    return redirect()->route('staff.nilai.index')->with('success', 'Penilaian berhasil disimpan.');
}
    /**
     * Update the specified assessment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateNilai(Request $request, Penilaian $penilaian)
    {
        if ($penilaian->staff_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak diizinkan mengubah penilaian ini.');
        }

        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'komentar' => 'nullable|string',
            'tanggal_penilaian' => 'required|date',
        ]);

        $penilaian->update([
            'nilai' => $request->nilai,
            'komentar' => $request->komentar,
            'tanggal_penilaian' => $request->tanggal_penilaian,
        ]);

        return redirect()->route('staff.nilai.index')->with('success', 'Penilaian berhasil diperbarui.');
    }

    /**
     * Remove the specified assessment from storage.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyNilai(Penilaian $penilaian)
    {
        if ($penilaian->staff_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak diizinkan menghapus penilaian ini.');
        }

        $penilaian->delete();

        return redirect()->route('staff.nilai.index')->with('success', 'Penilaian berhasil dihapus.');
    }
    public function showSelectionForm()
{
    $interns = User::where('role', 'pemagang')->orderBy('name', 'asc')->get();
    return view('staff.penilaian.pilih_peserta', compact('interns'));
}
public function indexTugas(Request $request)
    {
        // DIUBAH: Mengambil semua jurusan dan tugas terkait dalam satu query (Eager Loading)
        $jurusansWithTugas = Jurusan::with(['tugas' => function ($query) {
                                        $query->orderBy('tipe_tugas', 'asc')->orderBy('minggu_ke', 'asc');
                                    }])
                                    ->orderBy('nama_jurusan', 'asc')
                                    ->get();

        // Variabel $jurusans ini untuk mengisi dropdown di modal
        $jurusans = Jurusan::orderBy('nama_jurusan', 'asc')->get();

        return view('staff.tugas.index', compact('jurusansWithTugas', 'jurusans'));
    }

    /**
     * Menyimpan tugas baru ke database.
     */
    public function storeTugas(Request $request)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusans,id',
            'nama_tugas' => 'required|string|max:255',
            'tipe_tugas' => 'required|in:wajib,tambahan',
            'minggu_ke' => 'required|integer|min:0',
        ]);

        Tugas::create($request->all());

        return back()->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data tugas yang ada.
     */
    public function updateTugas(Request $request, Tugas $tugas)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusans,id',
            'nama_tugas' => 'required|string|max:255',
            'tipe_tugas' => 'required|in:wajib,tambahan',
            'minggu_ke' => 'required|integer|min:0',
        ]);

        $tugas->update($request->all());

        return back()->with('success', 'Tugas berhasil diperbarui.');
    }

    /**
     * Menghapus tugas dari database.
     */
    public function destroyTugas(Tugas $tugas)
    {
        $tugas->delete();
        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}