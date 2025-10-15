<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeAktivitas extends Model
{
    use HasFactory;

    protected $table = 'periode_aktivitas';

    protected $fillable = [
        'nama_periode',
        'tahun',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'jurusan_id',
        'is_active',
    ];

    /**
     * Relasi many-to-one ke Jurusan.
     * Setiap periode terikat pada satu jurusan.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
}
