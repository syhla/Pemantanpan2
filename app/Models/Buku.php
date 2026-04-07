<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // INI YANG KURANG
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'kode_buku','judul','penulis','penerbit','tahun_terbit','stok'
    ];

    public function peminjamanDetails()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }
}