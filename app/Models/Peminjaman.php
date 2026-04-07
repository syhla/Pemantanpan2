<?php

namespace App\Models;
use App\Models\Anggota;
use App\Models\PeminjamanDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory; // INI YANG KURANG
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $fillable = [
        'anggota_id','tanggal_pinjam','tanggal_kembali','status'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function details()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }
}
