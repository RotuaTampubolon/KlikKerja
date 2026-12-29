<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardStatistik;
use Illuminate\Contracts\View\View;

// GET /admin : dashboard Admin. Controller "invokable" (satu tugas = satu method __invoke).
class DashboardController extends Controller
{
    // Laravel menyuntikkan DashboardStatistik otomatis.
    public function __invoke(DashboardStatistik $statistik): View
    {
        return view('admin.dashboard', [
            'kartu' => $statistik->kartu(),
            'harian' => $statistik->harian(),
            'kategori' => $statistik->kategori(),
            'perluDitangani' => $statistik->perluDitangani(),
            'aktivitas' => $statistik->aktivitas(),
        ]);
    }
}
