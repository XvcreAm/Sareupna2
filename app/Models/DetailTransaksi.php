<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $primaryKey = 'detail_id';
    protected $table = 'detail_transaksis';
    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'subtotal'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id', 'transaksi_id');
    }

    public function produk()
    {
        return $this->belongsTo(produk::class, 'produk_id', 'produk_id');
    }
}
