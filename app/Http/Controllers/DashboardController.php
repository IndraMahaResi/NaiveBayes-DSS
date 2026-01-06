<?php

namespace App\Http\Controllers;

use App\Models\DataSpk;
use App\Models\NaiveBayesModel;
use App\Services\NaiveBayesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $naiveBayesService;

    public function __construct()
    {
        $this->naiveBayesService = new NaiveBayesService();
    }

    public function index()
    {
        $userId = Auth::id();
        
        // Statistik data
        $totalData = DataSpk::where('user_id', $userId)->count();
        $trainingData = DataSpk::where('user_id', $userId)
            ->whereNotNull('kelas_asli')
            ->count();
        
        // Data terbaru
        $recentData = DataSpk::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Evaluasi model
        $evaluation = $this->naiveBayesService->evaluate();
        
        // Statistik kelas
        $classDistribution = DataSpk::where('user_id', $userId)
            ->whereNotNull('kelas_prediksi')
            ->select('kelas_prediksi', DB::raw('count(*) as total'))
            ->groupBy('kelas_prediksi')
            ->pluck('total', 'kelas_prediksi')
            ->toArray();
        
        // Chart data
        $chartData = $this->getChartData($userId);
        
        // Model statistics
        $modelStats = $this->naiveBayesService->getStatistics();

        return view('dashboard', compact(
            'totalData',
            'trainingData',
            'recentData',
            'evaluation',
            'classDistribution',
            'chartData',
            'modelStats'
        ));
    }

    private function getChartData($userId)
    {
        // Data untuk line chart (trend data per bulan)
        $monthlyData = DataSpk::where('user_id', $userId)
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->get();
        
        // Data untuk pie chart (distribusi kelas)
        $classData = DataSpk::where('user_id', $userId)
            ->whereNotNull('kelas_prediksi')
            ->select('kelas_prediksi', DB::raw('count(*) as total'))
            ->groupBy('kelas_prediksi')
            ->get();
        
        return [
            'months' => $monthlyData->pluck('month'),
            'monthly_totals' => $monthlyData->pluck('total'),
            'classes' => $classData->pluck('kelas_prediksi'),
            'class_totals' => $classData->pluck('total'),
        ];
    }

    public function trainModel(Request $request)
    {
        try {
            $result = $this->naiveBayesService->train();
            
            if ($result) {
                $evaluation = $this->naiveBayesService->evaluate();
                
                return redirect()->route('dashboard')
                    ->with('success', 'Model berhasil dilatih!')
                    ->with('accuracy', "Akurasi: {$evaluation['accuracy']}%");
            } else {
                return redirect()->route('dashboard')
                    ->with('error', 'Tidak ada data training yang cukup.');
            }
        } catch (\Exception $e) {
            return redirect()->route('dashboard')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function quickPredict(Request $request)
    {
        $request->validate([
            'fitur1' => 'required|numeric',
            'fitur2' => 'required|numeric',
            'fitur3' => 'required|numeric',
            'fitur4' => 'required|numeric',
            'fitur5' => 'required|numeric',
        ]);

        $features = $request->only(['fitur1', 'fitur2', 'fitur3', 'fitur4', 'fitur5']);
        $prediction = $this->naiveBayesService->predict($features);

        return back()->with('prediction', $prediction)->withInput();
    }
}