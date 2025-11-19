<?php

namespace App\Http\Controllers;

use App\Models\Titipan;
use App\Models\Sewa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        
        $totalAktif = Titipan::whereNull('tgl_berakhir')->count();

        $sedangDisewa = Sewa::where('tgl_awal', '<=', $today)
            ->where('tgl_akhir', '>=', $today)
            ->distinct('id_titip')
            ->count('id_titip');

        $tersedia = $totalAktif - $sedangDisewa;

        $recentSewa = Sewa::with('titipan.kendaraan')
            ->where('tgl_awal', '>=', now()->subDays(7))
            ->orderBy('tgl_awal', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalAktif',
            'sedangDisewa',
            'tersedia',
            'recentSewa'
        ));
    }
}