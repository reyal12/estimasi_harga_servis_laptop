<?php

namespace App\Http\Controllers;

use App\Models\EstimasiServis;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = EstimasiServis::with('user')->latest();

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        $notifications = $query->paginate(10);

        return view('notifikasi.index', compact('notifications'));
    }
}
