<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaiveBayesModel extends Model
{
    use HasFactory;

    protected $table = 'naive_bayes_models';

    protected $fillable = [
        'user_id',
        'kelas',
        'means',
        'variances',
        'probabilitas_kelas',
    ];

    protected $casts = [
        'means' => 'array',
        'variances' => 'array',
        'probabilitas_kelas' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}