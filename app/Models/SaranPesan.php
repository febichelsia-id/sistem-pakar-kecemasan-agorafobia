<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranPesan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori',
        'rating',
        'pesan',
        'dibaca',
        'balasan_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}