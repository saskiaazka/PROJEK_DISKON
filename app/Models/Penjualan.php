<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_nota',
        'tgl',
        'total',
        'diskon',
        'total_diskon',
        'bayar',
        'kembali',
        'status',
    ];

    // Buat nomor nota otomatis setiap kali data dibuat
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($penjualan) {
            $last = self::latest('id')->first();
            $noUrut = $last ? intval(substr($last->no_nota, -4)) + 1 : 1;
            $penjualan->no_nota = 'PJ' . date('ymd') . str_pad($noUrut, 4, '0', STR_PAD_LEFT);
            $penjualan->tgl = now();
        });
    }

    // Contoh relasi ke DetailPenjualan
    // app/Models/Penjualan.php
public function detail()
{
    return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
}

}
