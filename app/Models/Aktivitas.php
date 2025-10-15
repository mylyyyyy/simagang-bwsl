<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    use HasFactory;

    protected $table = 'aktivitas';

     protected $fillable = [
        'user_id',
        'nama_aktivitas',
        'deskripsi',
        'tanggal',
        'status',
        'file_pendukung_path',
        'komentar_staff'
    ];

    protected $dates = ['tanggal'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Tugas (jika aktivitas terkait dengan tugas tertentu)
    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'nama_aktivitas', 'nama_tugas'); // Contoh relasi jika nama_aktivitas adalah nama_tugas
    }
}