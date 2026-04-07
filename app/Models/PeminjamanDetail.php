<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // INI YANG KURANG
use Illuminate\Database\Eloquent\Model;

class PeminjamanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'peminjaman_id','buku_id','qty'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

}
