<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aturan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_aturan',
        'gejala_id',
        'hipotesis',
        'densitas_pakar',
    ];

    protected $casts = [
        'hipotesis' => 'array',
    ];

    public function gejala()
    {
        return $this->belongsTo(Gejala::class);
    }
}