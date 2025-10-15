<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CriteriaExplanation;
use App\Models\EvaluationResult; // Pastikan Anda menggunakan model EvaluationResult
use App\Models\Criteria;

class DireksiController extends Controller
{
    public function index()
    {
        return view('direksi.home');
    }

    // Menampilkan halaman penilaian untuk Manager
    public function penilaianManager(Request $request) {
        // Ambil data Manager dan kriteria untuk Direksi ke Manager
        $managers = User::where('role', 'Manager')->get();
        $criterias = Criteria::where('feedback_type', 'Direksi ke Manager')->get();
    
        // Ambil penjelasan kriteria berdasarkan id kriteria
        $criteriaExplanations = [];
        foreach ($criterias as $criteria) {
            $criteriaExplanations[$criteria->id] = CriteriaExplanation::where('criteria_id', $criteria->id)->get();
        }
    
        return view('direksi.penilaian-manager', compact('managers', 'criterias', 'criteriaExplanations'));
    }

    // Menyimpan perhitungan dan nilai ke database serta perhitungan lainnya
    public function storePenilaian(Request $request) {
        $nilai = $request->input('nilai');
    
        $criterias = Criteria::where('feedback_type', 'Direksi ke Manager')->get();
        $managers = User::where('role', 'Manager')->get();
    
        // Matriks Keputusan
        $decisionMatrix = [];
    
        foreach ($nilai as $managerId => $criteriasData) {
            foreach ($criteriasData as $criteriaId => $level) {
                // Simpan level yang dipilih ke dalam matriks keputusan
                $decisionMatrix[$managerId][$criteriaId] = (int)$level; // Pastikan level adalah integer
            }
        }

        // Tambahkan A0 ke dalam matriks keputusan
        $maxValues = [];
        foreach ($criterias as $criteria) {
            $maxValues[$criteria->id] = max(array_column($decisionMatrix, $criteria->id));
        }
        $decisionMatrix['A0'] = $maxValues;

        // Normalisasi matriks
        list($normalizedMatrix) = $this->normalizeMatrix($decisionMatrix);
        // Pembobotan matriks
        $weightedNormalizedMatrix = $this->weightMatrix($normalizedMatrix, $criterias);
        // Menghitung Si (Fungsi Optimalisasi)
        $si = $this->calculateSi($weightedNormalizedMatrix);
        // Menghitung Ki (Peringkat Alternatif) tanpa A0
        $ki = $this->determineKi($si);

        // Mengurutkan berdasarkan nilai Ki dari terbesar ke terkecil, hanya untuk manager
        arsort($ki);

        // Add ranking
        $rankedKi = [];
        $rank = 1;
        foreach ($ki as $managerId => $value) {
            if ($managerId !== 'A0') { // Skip A0
                $rankedKi[$managerId] = [
                    'ki_value' => $value,
                    'rank' => $rank++
                ];
            }
        }

        // Simpan hasil penilaian ke dalam tabel EvaluationResult
        foreach ($managers as $manager) {
            foreach ($criterias as $criteria) {
                $evaluationResult = new EvaluationResult(); // Buat instance baru dari EvaluationResult
                $evaluationResult->manager_id = $manager->id; // ID Manager yang dinilai
                $evaluationResult->criteria_id = $criteria->id; // ID Kriteria
                $evaluationResult->nilai = $decisionMatrix[$manager->id][$criteria->id] ?? 0; // Nilai yang diberikan
                $evaluationResult->normalized_value = $normalizedMatrix[$manager->id][$criteria->id] ?? 0; // Nilai normalisasi
                $evaluationResult->weighted_value = $weightedNormalizedMatrix[$manager->id][$criteria->id] ?? 0; // Nilai berbobot
                $evaluationResult->si = $si[$manager->id] ?? 0; // Nilai Si
                $evaluationResult->ki = $ki[$manager->id] ?? 0; // Nilai Ki
                $evaluationResult->user_id = auth()->id(); // ID pengguna yang sedang login (Direksi)
                $evaluationResult->feedback_type = 'Direksi ke Manager'; // Tipe umpan balik
                $evaluationResult->created_at = now(); // Set timestamp created_at
                $evaluationResult->updated_at = now(); // Set timestamp updated_at
                $evaluationResult->save(); // Simpan instance ke database
            }
        }

        // Kirim data yang diperlukan ke view result
        return view('direksi.result', compact('managers', 'criterias', 'decisionMatrix', 'normalizedMatrix', 'weightedNormalizedMatrix', 'si', 'ki', 'rankedKi', 'maxValues'));
    }

    private function normalizeMatrix($decisionMatrix)
    {
        $normalized = [];
        $columnSums = [];
    
        // Hitung total untuk setiap kolom
        foreach ($decisionMatrix as $managerId => $criteriaData) {
            foreach ($criteriaData as $criteriaId => $value) {
                if (!isset($columnSums[$criteriaId])) {
                    $columnSums[$criteriaId] = 0;
                }
                $columnSums[$criteriaId] += $value;
            }
        }
    
        // Normalisasi dengan membagi setiap nilai dengan total kolom
        foreach ($decisionMatrix as $managerId => $criteriaData) {
            foreach ($criteriaData as $criteriaId => $value) {
                $normalizedValue = $columnSums[$criteriaId] > 0 ? $value / $columnSums[$criteriaId] : 0;
                $normalized[$managerId][$criteriaId] = $normalizedValue;
            }
        }
    
        return [$normalized]; // Kembalikan normalisasi
    }

    private function weightMatrix($normalizedMatrix, $criterias)
    {
        $weighted = [];
        foreach ($normalizedMatrix as $managerId => $criteriaData) {
            foreach ($criteriaData as $criteriaId => $normValue) {
                $weight = $criterias->firstWhere('id', $criteriaId)->weight;
                $weighted[$managerId][$criteriaId] = $normValue * $weight;
            }
        }
        return $weighted;
    }

    private function calculateSi($weightedNormalizedMatrix)
    {
        $si = [];
        foreach ($weightedNormalizedMatrix as $managerId => $criteriaData) {
            // Menghitung Si dengan menjumlahkan nilai weighted setiap alternatif
            $si[$managerId] = array_sum($criteriaData);
        }
        return $si;
    }

    private function determineKi($si)
    {
        $ki = [];
        $maxSi = max($si); // Dapatkan nilai Si tertinggi
        foreach ($si as $managerId => $value) {
            // Normalisasi Ki dengan membagi nilai Si alternatif dengan nilai Si tertinggi
            $ki[$managerId] = $maxSi > 0 ? $value / $maxSi : 0; // Hindari pembagian dengan nol
        }
        return $ki;
    }
}