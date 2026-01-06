<?php

namespace App\Services;

use App\Models\DataSpk;
use App\Models\NaiveBayesModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NaiveBayesService
{
    private $means = [];
    private $variances = [];
    private $classProbabilities = [];
    private $userId;

    public function __construct()
    {
        $this->userId = Auth::id();
    }

    /**
     * Train Naive Bayes model
     */
    public function train()
    {
        // Hapus model lama
        NaiveBayesModel::where('user_id', $this->userId)->delete();

        // Ambil data training (data yang memiliki kelas asli)
        $data = DataSpk::where('user_id', $this->userId)
            ->whereNotNull('kelas_asli')
            ->get();

        if ($data->isEmpty()) {
            return false;
        }

        // Kelompokkan data berdasarkan kelas
        $groupedData = $data->groupBy('kelas_asli');

        // Hitung probabilitas setiap kelas
        $totalData = $data->count();

        foreach ($groupedData as $class => $items) {
            $classCount = $items->count();
            $classProbability = $classCount / $totalData;

            // Inisialisasi array untuk mean dan variance
            $means = [];
            $variances = [];

            // Hitung mean untuk setiap fitur
            for ($i = 1; $i <= 5; $i++) {
                $featureValues = $items->pluck("fitur{$i}")->toArray();
                $mean = array_sum($featureValues) / $classCount;
                $means["fitur{$i}"] = $mean;

                // Hitung variance
                $sumSquaredDiff = 0;
                foreach ($featureValues as $value) {
                    $sumSquaredDiff += pow($value - $mean, 2);
                }
                $variance = $classCount > 1 ? $sumSquaredDiff / ($classCount - 1) : 0.01;
                $variances["fitur{$i}"] = max($variance, 0.01); // Avoid zero variance
            }

            // Simpan model ke database
            NaiveBayesModel::create([
                'user_id' => $this->userId,
                'kelas' => $class,
                'means' => $means,
                'variances' => $variances,
                'probabilitas_kelas' => $classProbability,
            ]);

            // Simpan ke cache memory juga
            $this->means[$class] = $means;
            $this->variances[$class] = $variances;
            $this->classProbabilities[$class] = $classProbability;
        }

        return true;
    }

    /**
     * Load model from database
     */
    private function loadModel()
    {
        if (empty($this->classProbabilities)) {
            try {
                $models = NaiveBayesModel::where('user_id', $this->userId)->get();

                // Debug log
                \Log::info('Loading models for user ' . $this->userId . ', found: ' . $models->count());

                if ($models->isEmpty()) {
                    \Log::warning('No trained model found for user ' . $this->userId);
                    $this->initializeDefaultModel(); // Initialize dengan default values
                    return;
                }

                foreach ($models as $model) {
                    // Ensure data is properly casted
                    $this->means[$model->kelas] = is_array($model->means)
                        ? $model->means
                        : json_decode($model->means, true);

                    $this->variances[$model->kelas] = is_array($model->variances)
                        ? $model->variances
                        : json_decode($model->variances, true);

                    $this->classProbabilities[$model->kelas] = (float) $model->probabilitas_kelas;
                }

                \Log::info('Model loaded successfully. Classes: ' . implode(', ', array_keys($this->classProbabilities)));
            } catch (\Exception $e) {
                \Log::error('Error loading model: ' . $e->getMessage());
                $this->initializeDefaultModel();
            }
        }
    }

    private function initializeDefaultModel()
    {
        \Log::info('Initializing default model for user ' . $this->userId);

        // Initialize dengan default values untuk 3 kelas
        $defaultClasses = ['Baik', 'Cukup', 'Kurang'];

        foreach ($defaultClasses as $class) {
            $this->means[$class] = [
                'fitur1' => 50.0,
                'fitur2' => 50.0,
                'fitur3' => 50.0,
                'fitur4' => 50.0,
                'fitur5' => 50.0,
            ];

            $this->variances[$class] = [
                'fitur1' => 100.0, // Large variance untuk awal
                'fitur2' => 100.0,
                'fitur3' => 100.0,
                'fitur4' => 100.0,
                'fitur5' => 100.0,
            ];

            $this->classProbabilities[$class] = 1 / 3; // Equal probability
        }

        \Log::info('Default model initialized');
    }

    /**
     * Predict class for new data
     */
    public function predict(array $features)
    {
        $this->loadModel();

        if (empty($this->classProbabilities)) {
            return [
                'kelas' => 'Belum ada model',
                'probabilitas' => 0,
                'all_probabilities' => []
            ];
        }

        $scores = [];
        $maxScore = -PHP_FLOAT_MAX;

        foreach ($this->classProbabilities as $class => $prior) {
            // Start with log of prior probability
            $score = log($prior);

            // Add log likelihood for each feature
            for ($i = 1; $i <= 5; $i++) {
                $x = $features["fitur{$i}"];
                $mean = $this->means[$class]["fitur{$i}"];
                $variance = $this->variances[$class]["fitur{$i}"];

                // Gaussian probability density function
                $exponent = -pow($x - $mean, 2) / (2 * $variance);
                $likelihood = exp($exponent) / sqrt(2 * pi() * $variance);

                // Add log likelihood (add small epsilon to avoid log(0))
                $score += log($likelihood + 1e-10);
            }

            $scores[$class] = $score;
            $maxScore = max($maxScore, $score);
        }

        // Convert log scores to probabilities using log-sum-exp trick
        $sumExp = 0;
        foreach ($scores as $class => $score) {
            $scores[$class] = exp($score - $maxScore);
            $sumExp += $scores[$class];
        }

        // Normalize
        $probabilities = [];
        $predictedClass = null;
        $maxProbability = 0;

        foreach ($scores as $class => $value) {
            $probability = $value / $sumExp;
            $probabilities[$class] = round($probability * 100, 2);

            if ($probability > $maxProbability) {
                $maxProbability = $probability;
                $predictedClass = $class;
            }
        }

        return [
            'kelas' => $predictedClass,
            'probabilitas' => $probabilities[$predictedClass] ?? 0,
            'all_probabilities' => $probabilities
        ];
    }

    /**
     * Evaluate model accuracy
     */
    public function evaluate()
    {
        $testData = DataSpk::where('user_id', $this->userId)
            ->whereNotNull('kelas_asli')
            ->get();

        if ($testData->isEmpty()) {
            return [
                'accuracy' => 0,
                'total' => 0,
                'correct' => 0,
                'confusion_matrix' => []
            ];
        }

        $correct = 0;
        $confusionMatrix = [];

        // 🔥 AMBIL SEMUA KELAS (MODEL + DATA)
        $modelClasses = NaiveBayesModel::where('user_id', $this->userId)
            ->pluck('kelas')
            ->toArray();

        $dataClasses = $testData
            ->pluck('kelas_asli')
            ->unique()
            ->toArray();

        $classes = array_unique(array_merge($modelClasses, $dataClasses));

        // 🧱 INIT CONFUSION MATRIX FULL
        foreach ($classes as $actual) {
            foreach ($classes as $predicted) {
                $confusionMatrix[$actual][$predicted] = 0;
            }
        }

        foreach ($testData as $data) {
            $prediction = $this->predict([
                'fitur1' => $data->fitur1,
                'fitur2' => $data->fitur2,
                'fitur3' => $data->fitur3,
                'fitur4' => $data->fitur4,
                'fitur5' => $data->fitur5,
            ]);

            $actual = trim($data->kelas_asli);
            $predicted = $prediction['kelas'];

            // 🛡️ GUARD DOUBLE SAFETY
            if (!isset($confusionMatrix[$actual])) {
                $confusionMatrix[$actual] = [];
            }

            if (!isset($confusionMatrix[$actual][$predicted])) {
                $confusionMatrix[$actual][$predicted] = 0;
            }

            $confusionMatrix[$actual][$predicted]++;

            if ($actual === $predicted) {
                $correct++;
            }
        }

        $accuracy = ($correct / $testData->count()) * 100;

        return [
            'accuracy' => round($accuracy, 2),
            'total' => $testData->count(),
            'correct' => $correct,
            'confusion_matrix' => $confusionMatrix
        ];
    }


    /**
     * Get model statistics
     */
    public function getStatistics()
    {
        $models = NaiveBayesModel::where('user_id', $this->userId)->get();

        $statistics = [];
        foreach ($models as $model) {
            $statistics[$model->kelas] = [
                'probabilitas' => round($model->probabilitas_kelas * 100, 2) . '%',
                'mean' => $model->means,
                'variance' => $model->variances,
                'jumlah_data' => DataSpk::where('user_id', $this->userId)
                    ->where('kelas_asli', $model->kelas)
                    ->count()
            ];
        }

        return $statistics;
    }
}
