<?php
namespace App\Http\Controllers;

use App\Models\EvaluationResult; 
use App\Models\Criteria; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class DireksiHistoryController extends Controller
{
    
    public function index()
    {
        // Fetch all evaluation sessions, grouped by the full timestamp
        $histories = EvaluationResult::with('manager')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m-%d %H:%i:%s") as created_at, user_id, feedback_type, COUNT(*) as count')
            ->groupBy('created_at', 'user_id', 'feedback_type')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('direksi.histori', compact('histories'));
    }

    public function showDetail($createdAt)
{
    // Fetch evaluation results based on the created_at timestamp
    $evaluationResults = EvaluationResult::whereRaw('DATE_FORMAT(created_at, "%Y-%m-%d %H:%i:%s") = ?', [$createdAt])
        ->with('manager', 'criteria')
        ->get();

    // Check if the evaluation results exist
    if ($evaluationResults->isEmpty()) {
        return redirect()->back()->with('error', 'Data not found.');
    }

    // Fetch unique managers and criteria
    $managers = $evaluationResults->pluck('manager')->unique('id');
    $criterias = $evaluationResults->pluck('criteria')->unique('id');

    // Prepare arrays to hold normalized values, weighted values, Si, and Ki
    $normalizedValues = [];
    $weightedValues = [];
    $siValues = [];
    $kiValues = [];

    foreach ($evaluationResults as $result) {
        $managerId = $result->manager_id;
        $criteriaId = $result->criteria_id;

        // Store normalized values
        $normalizedValues[$managerId][$criteriaId] = $result->normalized_value;

        // Store weighted values
        $weightedValues[$managerId][$criteriaId] = $result->weighted_value;

        // Store Si values
        $siValues[$managerId][$criteriaId] = $result->si;

        // Store Ki values
        $kiValues[$managerId] = $result->ki; // Assuming Ki is the same for each manager
    }

    // Calculate rankings based on Ki values
    $rankedManagers = $managers->map(function ($manager) use ($kiValues) {
        return [
            'manager' => $manager,
            'ki' => $kiValues[$manager->id] ?? 0,
        ];
    })->sortByDesc('ki')->values()->all();

    return view('direksi.detail', compact('evaluationResults', 'managers', 'criterias', 'normalizedValues', 'weightedValues', 'siValues', 'kiValues', 'rankedManagers'));
}
}