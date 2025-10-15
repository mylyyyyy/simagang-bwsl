<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianPemagangController extends Controller
{
    /**
     
     * @return \Illuminate\View\View
     */
    public function showSelectionForm()
{
    $interns = User::where('role', 'pemagang')
                   ->with('pendaftaran.jurusan') // Eager load untuk performa
                   ->orderBy('name', 'asc')
                   ->get();

    // [BARU] Ambil daftar jurusan unik dari peserta yang ada untuk dijadikan filter
    $jurusans = $interns->pluck('pendaftaran.jurusan')
                       ->filter() // Hapus jika ada peserta tanpa data jurusan
                       ->unique('id')
                       ->sortBy('nama_jurusan');

    return view('staff.penilaian.pilih_peserta', compact('interns', 'jurusans'));
}

    /**
   
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function calculateTopsis(Request $request)
    {
        // Validasi input, pastikan ada peserta yang dipilih
        $request->validate([
            'intern_ids' => 'required|array|min:1',
        ], [
            'intern_ids.required' => 'Anda harus memilih setidaknya satu peserta magang untuk dihitung.',
        ]);

        $selectedIds = $request->input('intern_ids');
        $interns = User::whereIn('id', $selectedIds)->get();

        // Definisikan kriteria TOPSIS
        $criterias = collect([
            (object)['id' => 1, 'name_criteria' => 'Absensi', 'weight' => 0.30, 'type' => 'benefit'],
            (object)['id' => 2, 'name_criteria' => 'Aktivitas', 'weight' => 0.30, 'type' => 'benefit'],
            (object)['id' => 3, 'name_criteria' => 'Penilaian Staff', 'weight' => 0.40, 'type' => 'benefit'],
        ]);

        // Buat Matriks Keputusan (Decision Matrix)
        $decisionMatrix = [];
        foreach ($interns as $intern) {
            $nilaiAbsensi = self::calculateNilaiAbsensi($intern->id);
            $nilaiAktivitas = self::calculateNilaiAktivitas($intern->id);
            $manualPenilaian = Penilaian::where('user_id', $intern->id)->orderBy('tanggal_penilaian', 'desc')->first();
            $nilaiManual = $manualPenilaian->nilai ?? 0;

            $decisionMatrix[$intern->id] = [
                1 => $nilaiAbsensi,
                2 => $nilaiAktivitas,
                3 => $nilaiManual,
            ];
        }

        // Inisialisasi variabel hasil
        $normalizedMatrix = [];
        $weightedMatrix = [];
        $ki = [];
        $dPlus = [];
        $dMinus = [];
        $aPlus = [];
        $aMinus = [];
        $rankedKi = [];

        // Lakukan perhitungan TOPSIS hanya jika ada data
        if (!empty($decisionMatrix)) {
            list($normalizedMatrix) = $this->normalizeMatrix($decisionMatrix);
            $weightedMatrix = $this->weightMatrix($normalizedMatrix, $criterias);
            list($ki, $dPlus, $dMinus, $aPlus, $aMinus) = $this->calculateTopsisKi($weightedMatrix, $criterias);
            arsort($ki); // Urutkan dari nilai Ki tertinggi
            $rank = 1;
            foreach ($ki as $id => $value) {
                $rankedKi[$id] = ['ki_value' => $value, 'rank' => $rank++];
            }
        }

        // Kirim semua data yang sudah dihitung ke view hasil
        return view('staff.penilaian.index', compact(
            'interns', 'criterias', 'decisionMatrix', 'normalizedMatrix',
            'weightedMatrix', 'ki', 'dPlus', 'dMinus', 'aPlus', 'aMinus', 'rankedKi'
        ));
    }

    // --- METODE PEMBANTU (HELPER METHODS) ---

    public static function calculateNilaiAbsensi($userId)
    {
        $absensiRecords = Absensi::where('user_id', $userId)->get();
        $totalBobotKehadiran = 0;
        $totalHariAbsen = $absensiRecords->count();

        if ($totalHariAbsen === 0) return 0;

        foreach ($absensiRecords as $record) {
            switch (strtolower($record->status)) {
                case 'hadir': $totalBobotKehadiran += 1.0; break;
                case 'sakit': $totalBobotKehadiran += 0.8; break;
                case 'izin': $totalBobotKehadiran += 0.7; break;
                default: $totalBobotKehadiran += 0.0; break;
            }
        }

        $skor = ($totalBobotKehadiran / $totalHariAbsen) * 10;
        return round($skor, 2);
    }

    public static function calculateNilaiAktivitas($userId)
    {
        $jumlahHariHadir = Absensi::where('user_id', $userId)
                                ->whereIn('status', ['hadir', 'sakit', 'izin'])
                                ->count();
        $jumlahAktivitasAccepted = Aktivitas::where('user_id', $userId)
                                            ->where('status', 'accepted')
                                            ->count();

        if ($jumlahHariHadir === 0) return 0;

        $skor = ($jumlahAktivitasAccepted / $jumlahHariHadir) * 10;
        return min(round($skor, 2), 10);
    }

    private function normalizeMatrix($decisionMatrix)
    {
        $normalized = [];
        $columnSums = [];

        foreach ($decisionMatrix as $row) {
            foreach ($row as $criteriaId => $value) {
                $columnSums[$criteriaId] = ($columnSums[$criteriaId] ?? 0) + pow($value, 2);
            }
        }

        foreach ($columnSums as $id => $value) {
            $columnSums[$id] = sqrt($value);
        }

        foreach ($decisionMatrix as $id => $row) {
            foreach ($row as $criteriaId => $value) {
                $normalized[$id][$criteriaId] = $columnSums[$criteriaId] > 0
                    ? $value / $columnSums[$criteriaId]
                    : 0;
            }
        }

        return [$normalized];
    }

    private function weightMatrix($normalizedMatrix, $criterias)
    {
        $weighted = [];
        foreach ($normalizedMatrix as $id => $row) {
            foreach ($row as $criteriaId => $value) {
                $weight = $criterias->firstWhere('id', $criteriaId)?->weight ?? 1;
                $weighted[$id][$criteriaId] = $value * $weight;
            }
        }
        return $weighted;
    }

    private function calculateTopsisKi($weightedMatrix, $criterias)
    {
        $aPlus = [];
        $aMinus = [];

        foreach ($criterias as $criteria) {
            $values = array_column($weightedMatrix, $criteria->id);
            $aPlus[$criteria->id] = max($values);
            $aMinus[$criteria->id] = min($values);
        }

        $dPlus = [];
        $dMinus = [];
        foreach ($weightedMatrix as $id => $row) {
            $sumPlus = 0;
            $sumMinus = 0;
            foreach ($criterias as $criteria) {
                $cid = $criteria->id;
                $currentValue = $row[$cid] ?? 0;
                $sumPlus += pow($currentValue - ($aPlus[$cid] ?? 0), 2);
                $sumMinus += pow($currentValue - ($aMinus[$cid] ?? 0), 2);
            }
            $dPlus[$id] = sqrt($sumPlus);
            $dMinus[$id] = sqrt($sumMinus);
        }

        $ki = [];
        foreach ($weightedMatrix as $id => $row) {
            $denominator = ($dPlus[$id] ?? 0) + ($dMinus[$id] ?? 0);
            $ki[$id] = $denominator > 0 ? ($dMinus[$id] ?? 0) / $denominator : 0;
        }

        return [$ki, $dPlus, $dMinus, $aPlus, $aMinus];
    }
}