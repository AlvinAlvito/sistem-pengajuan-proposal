<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\KuotaHarian;
use App\Models\Pemohon;
use Barryvdh\DomPDF\Facade\Pdf;

class PemohonController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM PEMOHON
    |--------------------------------------------------------------------------
    */
    public function form()
    {
        return view('pemohon.form');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGAJUAN & GENERATE ANTRIAN
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pemohon'       => 'required',
            'alamat'             => 'required',
            'no_hp'              => 'required',
            'jenis_pemohon'      => 'required',
            'jenis_proposal'     => 'required',
            'tanggal_penyerahan' => 'required|date',
        ]);

        $tanggal = $request->tanggal_penyerahan;

        // Cek kuota per tanggal
        $kuota = KuotaHarian::whereDate('tanggal', $tanggal)->first();
        $jumlahAntrian = Antrian::whereDate('tanggal_penyerahan', $tanggal)->count();

        if (!$kuota) {
            return back()->withErrors([
                'tanggal_penyerahan' => 'Kuota untuk tanggal tersebut belum tersedia'
            ])->withInput();
        }

        if ($jumlahAntrian >= $kuota->maks_antrian) {
            return back()->withErrors([
                'tanggal_penyerahan' => 'Kuota pada tanggal tersebut sudah penuh'
            ])->withInput();
        }

        // Simpan data pemohon
        $pemohon = Pemohon::create([
            'nama_pemohon' => $request->nama_pemohon,
            'nama_lembaga' => $request->nama_lembaga,
            'alamat'       => $request->alamat,
            'no_hp'        => $request->no_hp,
            'jenis_pemohon'=> $request->jenis_pemohon,
        ]);

        // Generate nomor antrian harian
        $last = Antrian::whereDate('tanggal_penyerahan', $tanggal)
                       ->orderBy('nomor_antrian', 'desc')
                       ->first();

        $nomor = $last ? $last->nomor_antrian + 1 : 1;

        // Simpan data antrian
        $antrian = Antrian::create([
            'pemohon_id'         => $pemohon->id,
            'jenis_proposal'     => $request->jenis_proposal,
            'tanggal_penyerahan' => $tanggal,
            'nomor_antrian'      => $nomor,
            'status'             => 'menunggu',
        ]);

        return redirect()->route('pemohon.bukti', $antrian->id);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN BUKTI ANTRIAN + QR CODE
    |--------------------------------------------------------------------------
    */
    public function bukti($id)
    {
        $antrian = Antrian::with('pemohon')->findOrFail($id);
        return view('pemohon.bukti', compact('antrian'));
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK BUKTI ANTRIAN (PDF)
    |--------------------------------------------------------------------------
    */
    public function cetak($id)
    {
        $antrian = Antrian::with('pemohon')->findOrFail($id);

        $pdf = Pdf::loadView('pemohon.pdf', compact('antrian'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download(
            'bukti-antrian-' .
            $antrian->tanggal_penyerahan . '-' .
            $antrian->nomor_antrian . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TRACKING STATUS ANTRIAN (PUBLIK)
    |--------------------------------------------------------------------------
    */
    public function tracking(Request $request, $nomor = null)
    {
        $nomor = $nomor ?? $request->query('nomor');

        if (!$nomor) {
            return view('pemohon.tracking');
        }

        $antrian = Antrian::with('pemohon')
            ->where('nomor_antrian', $nomor)
            ->first();

        if (!$antrian) {
            return redirect()->route('pemohon.tracking')
                ->withErrors(['nomor' => 'Nomor antrian tidak ditemukan']);
        }

        return view('pemohon.tracking', compact('antrian'));
    }
}

