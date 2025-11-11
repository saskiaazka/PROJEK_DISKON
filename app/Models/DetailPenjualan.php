<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_penjualan',
        'id_minuman',
        'jumlah',
        'subtotal',
    ];

    // app/Models/DetailPenjualan.php
public function penjualan()
{
    return $this->belongsTo(Penjualan::class, 'id_penjualan'); // tambahkan key manual
}

public function minuman()
{
    return $this->belongsTo(Minuman::class, 'id_minuman');
}


}
