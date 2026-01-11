<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Pemohon;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        return view('admin.dashboard', [
            // 🔹 STATISTIK
            'total_pemohon'     => Pemohon::count(),
            'total_antrian'     => Antrian::count(),
            'antrian_hari_ini'  => Antrian::whereDate('tanggal_penyerahan', $today)->count(),
            'selesai'           => Antrian::where('status', 'selesai')->count(),
            'menunggu'          => Antrian::where('status', 'menunggu')->count(),

            // 🔹 DATA TERBARU
            'latest_antrian'    => Antrian::orderBy('created_at', 'desc')
                                           ->limit(5)
                                           ->get(),
        ]);
    }
}
