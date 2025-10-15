<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';

    protected $fillable = [
        'nama_jurusan',
        'parent_id',
    ];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

   

    /**
     * Relasi one-to-many ke PeriodeAktivitas.
     * Satu jurusan bisa memiliki banyak periode aktivitas.
     */
    public function periodeAktivitas()
    {
        return $this->hasMany(PeriodeAktivitas::class, 'jurusan_id');
    }

    /**
     * Relasi one-to-many ke Tugas.
     * Satu jurusan bisa memiliki banyak tugas.
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'jurusan_id');
    }


}