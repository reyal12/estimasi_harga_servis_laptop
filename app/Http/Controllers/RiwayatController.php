<?php

namespace App\Http\Controllers;

use App\Models\EstimasiServis;
use App\Services\FuzzyEstimationService;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function __construct(private FuzzyEstimationService $fuzzy) {}

    public function index(Request $request)
    {
        $query = EstimasiServis::query()->with('user');
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        $riwayat = $query->orderByDesc('created_at')->paginate(10);

        return view('riwayat.index', compact('riwayat'));
    }

    public function show(Request $request, int $id)
    {
        $query = EstimasiServis::where('id', $id);
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        $estimasi = $query->firstOrFail();

        $fuzzyConfig = $this->fuzzy->configuration();

        return view('riwayat.detail', compact('estimasi', 'fuzzyConfig'));
    }

    public function destroy(Request $request, int $id)
    {
        $query = EstimasiServis::where('id', $id);
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        $estimasi = $query->firstOrFail();

        $estimasi->delete();

        return redirect()->route('riwayat.index')
            ->with('success', 'Catatan estimasi berhasil dihapus.');
    }
}
