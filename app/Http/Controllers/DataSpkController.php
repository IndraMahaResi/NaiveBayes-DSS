<?php

namespace App\Http\Controllers;

use App\Models\DataSpk;
use App\Services\NaiveBayesService;
use Illuminate\Http\Request;
use App\Exports\DataSpkExport;
use App\Exports\TemplateExport;
use App\Imports\DataSpkImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;



class DataSpkController extends Controller
{
    protected $naiveBayesService;

    public function __construct()
    {
        $this->naiveBayesService = new NaiveBayesService();
        // $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = DataSpk::where('user_id', Auth::id());

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kelas_prediksi', 'like', "%{$search}%")
                    ->orWhere('kelas_asli', 'like', "%{$search}%");
            });
        }

        // Filter kelas
        if ($request->has('kelas')) {
            $query->where('kelas_prediksi', $request->kelas);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $data = $query->paginate(10)->withQueryString();

        // Get unique classes for filter
        $classes = DataSpk::where('user_id', Auth::id())
            ->whereNotNull('kelas_prediksi')
            ->distinct()
            ->pluck('kelas_prediksi');

        return view('data.index', compact('data', 'classes'));
    }

    public function create()
    {
        return view('data.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'fitur1' => 'required|numeric|min:0',
            'fitur2' => 'required|numeric|min:0',
            'fitur3' => 'required|numeric|min:0',
            'fitur4' => 'required|numeric|min:0',
            'fitur5' => 'required|numeric|min:0',
            'kelas_asli' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Lakukan prediksi
        $features = $request->only(['fitur1', 'fitur2', 'fitur3', 'fitur4', 'fitur5']);
        $prediction = $this->naiveBayesService->predict($features);

        $data = DataSpk::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'fitur1' => $request->fitur1,
            'fitur2' => $request->fitur2,
            'fitur3' => $request->fitur3,
            'fitur4' => $request->fitur4,
            'fitur5' => $request->fitur5,
            'kelas_asli' => $request->kelas_asli,
            'kelas_prediksi' => $prediction['kelas'],
            'probabilitas' => $prediction['probabilitas'],
        ]);

        return redirect()->route('data.index')
            ->with('success', 'Data berhasil ditambahkan.')
            ->with('prediction', "Prediksi: {$prediction['kelas']} ({$prediction['probabilitas']}%)");
    }

    public function show(DataSpk $data)
    {
        // Authorization
        if ($data->user_id !== Auth::id()) {
            abort(403);
        }

        // Get all probabilities for this data
        $allProbabilities = $this->naiveBayesService->predict([
            'fitur1' => $data->fitur1,
            'fitur2' => $data->fitur2,
            'fitur3' => $data->fitur3,
            'fitur4' => $data->fitur4,
            'fitur5' => $data->fitur5,
        ]);

        return view('data.show', compact('data', 'allProbabilities'));
    }

    public function edit(DataSpk $data)
    {
        if ($data->user_id !== Auth::id()) {
            abort(403);
        }

        return view('data.edit', compact('data'));
    }

    public function update(Request $request, DataSpk $data)
    {
        if ($data->user_id !== Auth::id()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'fitur1' => 'required|numeric|min:0',
            'fitur2' => 'required|numeric|min:0',
            'fitur3' => 'required|numeric|min:0',
            'fitur4' => 'required|numeric|min:0',
            'fitur5' => 'required|numeric|min:0',
            'kelas_asli' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update prediksi jika fitur berubah
        $featuresChanged = $data->fitur1 != $request->fitur1
            || $data->fitur2 != $request->fitur2
            || $data->fitur3 != $request->fitur3
            || $data->fitur4 != $request->fitur4
            || $data->fitur5 != $request->fitur5;

        if ($featuresChanged) {
            $prediction = $this->naiveBayesService->predict($request->only(['fitur1', 'fitur2', 'fitur3', 'fitur4', 'fitur5']));

            $data->kelas_prediksi = $prediction['kelas'];
            $data->probabilitas = $prediction['probabilitas'];
        }

        $data->nama = $request->nama;
        $data->fitur1 = $request->fitur1;
        $data->fitur2 = $request->fitur2;
        $data->fitur3 = $request->fitur3;
        $data->fitur4 = $request->fitur4;
        $data->fitur5 = $request->fitur5;
        $data->kelas_asli = $request->kelas_asli;

        $data->save();

        return redirect()->route('data.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(DataSpk $data)
    {
        if ($data->user_id !== Auth::id()) {
            abort(403);
        }

        $data->delete();

        return redirect()->route('data.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function destroyAll(Request $request)
    {
        $type = $request->type ?? 'all';

        switch ($type) {
            case 'training':
                DataSpk::where('user_id', Auth::id())
                    ->whereNotNull('kelas_asli')
                    ->delete();
                break;

            case 'prediction':
                DataSpk::where('user_id', Auth::id())
                    ->whereNull('kelas_asli')
                    ->delete();
                break;

            default:
                DataSpk::where('user_id', Auth::id())->delete();
                break;
        }

        return redirect()->route('data.index')
            ->with('success', "Data {$type} berhasil direset.");
    }

    public function export()
    {
        return Excel::download(new DataSpkExport(), 'data-spk-' . date('Y-m-d-H-i') . '.xlsx');
    }

    public function downloadTemplate()
    {
        return Excel::download(new TemplateExport(), 'template-import.xlsx');
    }

    public function showImport()
    {
        return view('data.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $import = new DataSpkImport();
            Excel::import($import, $request->file('file'));

            $imported = $import->getImportedCount();
            $skipped = $import->getSkippedCount();

            $message = "Import selesai. {$imported} data berhasil diimport.";
            if ($skipped > 0) {
                $message .= " {$skipped} data duplikat dilewati.";
            }

            return redirect()->route('data.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function batchPredict(Request $request)
    {
        $dataIds = $request->input('data_ids');

        // 🔥 FIX UTAMA: handle kalau data_ids masih STRING JSON
        if (is_string($dataIds)) {
            $dataIds = json_decode($dataIds, true);
        }

        if (!is_array($dataIds) || empty($dataIds)) {
            return redirect()->route('data.index')
                ->with('error', 'Tidak ada data yang dipilih.');
        }

        $updated = 0;

        foreach ($dataIds as $id) {
            $data = DataSpk::where('user_id', Auth::id())->find($id);

            if ($data) {
                $prediction = $this->naiveBayesService->predict([
                    'fitur1' => $data->fitur1,
                    'fitur2' => $data->fitur2,
                    'fitur3' => $data->fitur3,
                    'fitur4' => $data->fitur4,
                    'fitur5' => $data->fitur5,
                ]);

                $data->update([
                    'kelas_prediksi' => $prediction['kelas'],
                    'probabilitas' => $prediction['probabilitas'],
                ]);

                $updated++;
            }
        }

        return redirect()->route('data.index')
            ->with('success', "{$updated} data berhasil diprediksi ulang.");
    }
}
