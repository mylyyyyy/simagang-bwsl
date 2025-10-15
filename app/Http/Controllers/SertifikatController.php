<?php

namespace App\Http\Controllers;

use App\Models\User; // Untuk model User (pemagang)
use App\Models\Pendaftaran; // Untuk data pendaftaran
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jika Anda perlu Auth di sini
use Illuminate\Support\Facades\Log; // Untuk logging error

// Jika Anda masih ingin opsi generate PDF langsung dari data, pastikan Dompdf terinstal
use Dompdf\Dompdf;
use Dompdf\Options;

class SertifikatController extends Controller
{
    /**
     * Menampilkan daftar pemagang untuk manajemen sertifikat (upload/lihat).
     * Hanya dapat diakses oleh Staff.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua user dengan role 'pemagang' dan eager load pendaftaran
        $pemagangList = User::where('role', 'pemagang')->with('pendaftaran')->orderBy('name', 'asc')->get();

        return view('staff.sertifikat.index', compact('pemagangList'));
    }

    /**
     * Menampilkan form upload sertifikat untuk pemagang tertentu.
     * Hanya dapat diakses oleh Staff.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function showUploadForm(User $user)
    {
        // Pastikan user adalah pemagang
        if ($user->role !== 'pemagang') {
            abort(404, 'Halaman ini hanya untuk pemagang.');
        }

        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        // Jika pemagang belum mendaftar atau pendaftarannya belum approved, mungkin tidak bisa upload sertifikat
        if (!$pendaftaran || $pendaftaran->status !== 'approved') {
            return redirect()->route('staff.sertifikat.index')->with('error', 'Sertifikat hanya dapat diunggah untuk pemagang yang pendaftarannya sudah disetujui.');
        }

        return view('staff.sertifikat.upload_form', compact('user', 'pendaftaran'));
    }

    /**
     * Memproses upload sertifikat (Base64) dan menyimpannya ke database.
     * Hanya dapat diakses oleh Staff.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadCertificate(Request $request, User $user)
    {
        // Pastikan user adalah pemagang
        if ($user->role !== 'pemagang') {
            return back()->with('error', 'Sertifikat hanya dapat diunggah untuk pemagang.');
        }

        $request->validate([
            'certificate_file_base64' => 'required|string', // Data Base64 dari file
            'certificate_original_filename' => 'required|string|max:255', // Nama file asli
        ]);

        try {
            $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

            if (!$pendaftaran) {
                return back()->with('error', 'Data pendaftaran pemagang tidak ditemukan.');
            }

            // Simpan data Base64 dan nama file ke tabel pendaftarans
            $pendaftaran->certificate_data = $request->input('certificate_file_base64');
            $pendaftaran->certificate_filename = $request->input('certificate_original_filename');
            $pendaftaran->save();

            return redirect()->route('staff.sertifikat.index')->with('success', 'Sertifikat untuk ' . $user->name . ' berhasil diunggah!');

        } catch (\Exception $e) {
            Log::error('Error uploading certificate: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'filename' => $request->input('certificate_original_filename'),
                'exception' => $e
            ]);
            return back()->with('error', 'Terjadi kesalahan saat mengunggah sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman untuk pemagang mengunduh sertifikat mereka.
     * Hanya dapat diakses oleh Pemagang.
     *
     * @return \Illuminate\View\View
     */
    public function showMyCertificate()
    {
        $user = Auth::user();
        if ($user->role !== 'pemagang') {
            abort(403, 'Akses ditolak. Anda bukan pemagang.');
        }

        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        // Anda bisa menambahkan logika di sini untuk mengecek syarat unduh sertifikat
        // Misalnya: harus sudah selesai magang, nilai sudah keluar, dll.
        // if (!$pendaftaran || $pendaftaran->status !== 'completed_internship') {
        //     return view('pemagang.sertifikat.download', ['certificateAvailable' => false]);
        // }

        // Kirimkan data pendaftaran ke view agar bisa dicek ketersediaan sertifikat
        return view('pemagang.sertifikat.download', compact('pendaftaran'));
    }

    /**
     * Memproses pengunduhan sertifikat (Base64) untuk pemagang yang sedang login.
     * Hanya dapat diakses oleh Pemagang.
     *
     * @return \Illuminate\Http\Response
     */
    public function downloadCertificate()
    {
        $user = Auth::user();
        if ($user->role !== 'pemagang') {
            abort(403, 'Akses ditolak. Anda bukan pemagang.');
        }

        $pendaftaran = Pendaftaran::where('user_id', $user->id)->first();

        if (!$pendaftaran || !$pendaftaran->certificate_data || !$pendaftaran->certificate_filename) {
            return back()->with('error', 'Sertifikat Anda belum tersedia atau belum diunggah.');
        }

        $base64Data = $pendaftaran->certificate_data;
        $filename = $pendaftaran->certificate_filename;

        // Ekstrak MIME type dari Data URI (misal: data:application/pdf;base64,...)
        $mimeType = 'application/octet-stream'; // Default
        $dataOnly = $base64Data;

        if (preg_match('/^data:([a-zA-Z0-9]+\/[a-zA-Z0-9\-\.]+);base64,(.*)$/', $base64Data, $matches)) {
            $mimeType = $matches[1];
            $dataOnly = $matches[2];
        }

        // Dekode Base64
        $decodedData = base64_decode($dataOnly);

        // Pastikan decoding berhasil
        if ($decodedData === false) {
            Log::error('Failed to decode certificate Base64 data for user: ' . $user->id);
            return back()->with('error', 'Gagal memproses sertifikat. Silakan hubungi admin.');
        }

        return response($decodedData)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Generate a PDF certificate for a specific intern (opsi dinamis, jika masih diperlukan).
     * Ini bisa digunakan untuk generate sertifikat secara dinamis, bukan upload.
     *
     * @param  \App\Models\User  $user The intern user model
     * @return \Illuminate\Http\Response
     */
    public function generatePdf(User $user)
    {
        if ($user->role !== 'pemagang') {
            abort(404, 'Sertifikat hanya dapat dibuat untuk pemagang.');
        }

        $pendaftaran = $user->pendaftaran;

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        $html = view('staff.sertifikat.certificate_template', compact('user', 'pendaftaran'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream('sertifikat_' . str_replace(' ', '_', $user->name) . '.pdf');
    }
}
