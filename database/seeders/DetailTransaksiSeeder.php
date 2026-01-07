<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailTransaksiSeeder extends Seeder
{
    public function run()
    {
        DB::table('detail_transaksis')->insert([
            [
                'detail_id' => 1,
                'transaksi_id' => 1,   // harus ada transaksi_id=1 di tabel transaksi
                'produk_id' => 1,      // harus ada produk_id=1
                'jumlah' => 2,
                'subtotal' => 300000,
            ],
            [
                'detail_id' => 2,
                'transaksi_id' => 2,
                'produk_id' => 2,
                'jumlah' => 1,
                'subtotal' => 250000,
            ],
        ]);
    }
}
