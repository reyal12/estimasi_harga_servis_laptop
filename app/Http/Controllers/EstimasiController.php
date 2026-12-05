<?php

namespace App\Http\Controllers;

use App\Http\Requests\EstimasiRequest;
use App\Models\EstimasiServis;
use App\Services\FuzzyEstimationService;
use Illuminate\Http\Request;

class EstimasiController extends Controller
{
    public function __construct(private FuzzyEstimationService $fuzzy) {}

    public function create()
    {
        $customerInputs = $this->fuzzy->configuration()['customer_inputs'];

        return view('pengguna.estimasi.form', compact('customerInputs'));
    }

    public function store(EstimasiRequest $request)
    {
        $token      = $request->attributes->get('session_token');
        $config = $this->fuzzy->configuration();
        $frequencyChoice = $request->string('frekuensi_keluhan')->toString();
        $impactChoice = $request->string('dampak_penggunaan')->toString();
        $frequencyOption = $config['customer_inputs']['frekuensi_keluhan'][$frequencyChoice];
        $impactOption = $config['customer_inputs']['dampak_penggunaan'][$impactChoice];
        $frekuensi = (float) $frequencyOption['crisp'];
        $usia       = (float) $request->input('usia_laptop');
        $dampak = (float) $impactOption['crisp'];

        $data = $this->fuzzy->estimate($frekuensi, $usia, $dampak);

        $estimasi = EstimasiServis::create([
            'user_id'             => $request->user()->id,
            'session_token'       => $token,
            'tingkat_kerusakan'   => $frekuensi,
            'usia_laptop'         => $usia,
            'kesulitan_perbaikan' => $dampak,
            'estimasi_biaya'      => $data['estimasi_biaya'],
            'kategori_biaya'      => $data['kategori_biaya'],
            'detail_fuzzy'        => [
                'input_pelanggan' => [
                    'frekuensi_keluhan' => [
                        'pilihan' => $frequencyChoice,
                        'label' => $frequencyOption['label'],
                        'crisp' => $frekuensi,
                    ],
                    'dampak_penggunaan' => [
                        'pilihan' => $impactChoice,
                        'label' => $impactOption['label'],
                        'crisp' => $dampak,
                    ],
                ],
                'derajat_keanggotaan' => $data['derajat_keanggotaan'] ?? null,
                'aturan_aktif'        => $data['aturan_aktif'] ?? null,
            ],
            'versi_fuzzy'         => $data['versi_fuzzy'] ?? '1.0',
        ]);

        return redirect()->route('estimasi.hasil', $estimasi->id);
    }

    public function hasil(Request $request, int $id)
    {
        $query = EstimasiServis::where('id', $id);
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        $estimasi = $query->firstOrFail();

        $fuzzyConfig = $this->fuzzy->configuration();

        return view('pengguna.estimasi.hasil', compact('estimasi', 'fuzzyConfig'));
    }
}
