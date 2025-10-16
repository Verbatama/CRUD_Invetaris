<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
       protected $fillable = [
        'kode_barang',
        'nama_barang',
        'jumlah',
        'lokasi',
        'kondisi',
        'tanggal_masuk',
    ];
}
