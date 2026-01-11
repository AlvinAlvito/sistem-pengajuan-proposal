<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $fillable = [
        'pemohon_id',
        'jenis_proposal',
        'tanggal_penyerahan',
        'nomor_antrian',
        'status'
    ];

    public function pemohon()
    {
        return $this->belongsTo(Pemohon::class);
    }
}
