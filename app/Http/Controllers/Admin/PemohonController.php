<?php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemohon;
use Illuminate\Http\Request;

class PemohonController extends Controller
{
    public function index()
    {
        $pemohons = Pemohon::latest()->get();
        return view('admin.pemohon.index', compact('pemohons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemohon'  => 'required',
            'alamat'        => 'required',
            'no_hp'         => 'required',
            'jenis_pemohon' => 'required'
        ]);

        Pemohon::create($request->all());

        return back()->with('success', 'Data pemohon berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $pemohon = Pemohon::findOrFail($id);
        $pemohon->update($request->all());

        return back()->with('success', 'Data pemohon berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pemohon::findOrFail($id)->delete();
        return back()->with('success', 'Data pemohon berhasil dihapus');
    }
}
