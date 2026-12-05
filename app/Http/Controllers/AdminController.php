<?php

namespace App\Http\Controllers;

use App\Models\EstimasiServis;
use App\Models\User;
use App\Services\FuzzyEstimationService;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        $stats = [
            'pelanggan' => User::where('role', 'pengguna')->count(),
            'estimasi' => EstimasiServis::count(),
            'mahal' => EstimasiServis::where('kategori_biaya', 'Mahal')->count(),
        ];
        $riwayatTerbaru = EstimasiServis::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('users', 'stats', 'riwayatTerbaru'));
    }

    public function model(FuzzyEstimationService $fuzzy)
    {
        $fuzzyConfig = $fuzzy->configuration();

        return view('admin.model', compact('fuzzyConfig'));
    }
}
