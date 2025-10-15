<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'user_id',
        'periode_id',
        'jurusan_id',
        'nama',
        'jenis_kelamin',
        'agama',
        'asal_pendidikan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'lama_magang',
        'status', // pending, approved, rejected
        'certificate_data',
        'certificate_filename',
        'tanggal_mulai'
    ];

    /**
     * Relasi many-to-one ke User.
     * Setiap pendaftaran dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi many-to-one ke Jurusan.
     * Setiap pendaftaran terikat pada satu jurusan.
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
    public function periode()
    {
        return $this->belongsTo(PeriodeAktivitas::class, 'periode_id');
    }
}