<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'pemagang_id',
        'criteria_id',
        'nilai',
        'normalized_value',
        'weighted_value',
        'si',
        'ki',
        'user_id',
        'created_at',
        'updated_at',
    ];
}
