<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KuotaHarian;
use Illuminate\Http\Request;

class KuotaHarianController extends Controller
{
    public function index()
    {
        $kuotas = KuotaHarian::orderBy('tanggal')->get();
        return view('admin.kuota.index', compact('kuotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'      => 'required|date|unique:kuota_harian,tanggal',
            'maks_antrian' => 'required|numeric'
        ]);

        KuotaHarian::create($request->all());

        return back()->with('success', 'Kuota berhasil ditambahkan');
    }
}
