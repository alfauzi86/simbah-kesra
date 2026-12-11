<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\HibahPlaceholder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the administrator dashboard.
     */
    public function __invoke(): View
    {
        $rekapTahunan = HibahPlaceholder::rekapTahunan();

        return view('admin.dashboard', [
            'ringkasan' => HibahPlaceholder::ringkasan(),
            'rekapTahunan' => $rekapTahunan,
            'penerima' => HibahPlaceholder::penerima(),
            'calonPenerima' => collect(HibahPlaceholder::calonPenerima())->groupBy('tahun'),
            'tahunTersedia' => array_column($rekapTahunan, 'tahun'),
            'nilaiTertinggi' => max(array_column($rekapTahunan, 'total')),
        ]);
    }
}
