<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Pemohon;
use App\Models\KuotaHarian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AntrianController extends Controller
{
    // ================= ADMIN =================

    public function index()
    {
        $antrians = Antrian::with('pemohon')
            ->orderBy('tanggal_penyerahan')
            ->orderBy('nomor_antrian')
            ->get();

        return view('admin.antrian.index', compact('antrians'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        Antrian::findOrFail($id)->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status antrian diperbarui');
    }


    // ================= PEMOHON (PUBLIC) =================

    public function daftar(Request $request)
    {
        $request->validate([
            'nama_pemohon'      => 'required',
            'alamat'            => 'required',
            'no_hp'             => 'required',
            'jenis_pemohon'     => 'required',
            'tanggal_penyerahan'=> 'required|date'
        ]);

        // 1. Cek kuota harian
        $kuota = KuotaHarian::where('tanggal', $request->tanggal_penyerahan)->first();

        if (!$kuota) {
            return back()->withErrors(['tanggal' => 'Kuota untuk tanggal ini belum tersedia']);
        }

        $jumlahHariIni = Antrian::whereDate('tanggal_penyerahan', $request->tanggal_penyerahan)->count();

        if ($jumlahHariIni >= $kuota->maks_antrian) {
            return back()->withErrors(['tanggal' => 'Kuota antrian pada tanggal ini sudah penuh']);
        }

        // 2. Simpan pemohon
        $pemohon = Pemohon::create([
            'nama_pemohon'  => $request->nama_pemohon,
            'nama_lembaga'  => $request->nama_lembaga,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'jenis_pemohon' => $request->jenis_pemohon,
        ]);

        // 3. Generate nomor antrian
        $nomorAntrian = $jumlahHariIni + 1;

        $antrian = Antrian::create([
            'pemohon_id'        => $pemohon->id,
            'tanggal_penyerahan'=> $request->tanggal_penyerahan,
            'nomor_antrian'     => $nomorAntrian,
            'status'            => 'menunggu'
        ]);

        // 4. Bukti antrian
        return view('bukti-antrian', [
            'nama'    => $pemohon->nama_pemohon,
            'tanggal' => $antrian->tanggal_penyerahan,
            'nomor'   => $antrian->nomor_antrian
        ]);
    }
}
