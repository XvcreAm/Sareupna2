<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $primaryKey = 'transaksi_id';

    protected $fillable = [
        'user_id',
        'total_harga',
        'status_pembayaran',
        'metode_pembayaran',
        'tanggal_transaksi'
    ];

    public function pengguna()
    {
        return $this->belongsTo(Penggunas::class, 'user_id', 'id');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id', 'transaksi_id');
    }
}
