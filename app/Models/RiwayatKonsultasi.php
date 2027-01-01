<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatKonsultasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gejala_terpilih',
        'status_keputusan',
        'kode_hipotesis',
        'nama_gangguan',
        'nilai_kepercayaan',
        'detail_perhitungan',
    ];

    protected $casts = [
        'gejala_terpilih' => 'array',
        'detail_perhitungan' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}