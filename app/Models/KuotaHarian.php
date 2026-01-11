<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuotaHarian extends Model
{
    protected $table = 'kuota_harian';

    protected $fillable = [
        'tanggal',
        'maks_antrian'
    ];
}
