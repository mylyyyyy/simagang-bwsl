<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian'; // Nama tabel

    protected $fillable = [
        'user_id',
        'staff_id',
        
        'nilai',
        'komentar',
        'tanggal_penilaian',
    ];

    /**
     * Get the intern (user) that owns the assessment.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the staff (user) who made the assessment.
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}

