<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criterias'; // atau 'criteria' tergantung nama tabel kamu
    protected $guarded = []; // biar mass assignment jalan
}
