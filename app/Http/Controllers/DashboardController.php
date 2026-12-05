<?php

namespace App\Http\Controllers;

use App\Models\EstimasiServis;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $jumlahEstimasi = EstimasiServis::where('user_id', $user->id)->count();

        return view('pengguna.dashboard', compact('jumlahEstimasi', 'user'));
    }
}
