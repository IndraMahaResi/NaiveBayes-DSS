<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSpk extends Model
{
    use HasFactory;

    protected $table = 'data_spk';
    
    protected $fillable = [
        'user_id',
        'nama',
        'fitur1',
        'fitur2',
        'fitur3',
        'fitur4',
        'fitur5',
        'kelas_asli',
        'kelas_prediksi',
        'probabilitas',
    ];

    protected $casts = [
        'fitur1' => 'float',
        'fitur2' => 'float',
        'fitur3' => 'float',
        'fitur4' => 'float',
        'fitur5' => 'float',
        'probabilitas' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk filtering
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%");
        });

        $query->when($filters['kelas'] ?? false, function ($query, $kelas) {
            return $query->where('kelas_prediksi', $kelas);
        });
    }
}