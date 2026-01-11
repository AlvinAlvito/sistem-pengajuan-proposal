<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemohon extends Model
{
    protected $fillable = [
        'nama_pemohon',
        'nama_lembaga',
        'alamat',
        'no_hp',
        'jenis_pemohon'
    ];

    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }
}
