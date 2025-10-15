<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'jurusan_id',
        'nama_tugas',
        'tipe_tugas', // wajib, tambahan
        'minggu_ke',
    ];

    /**
     * Relasi many-to-one ke Jurusan.
     * Setiap tugas terikat pada satu jurusan.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

}