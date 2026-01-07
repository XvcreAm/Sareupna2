<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
     public function run()
    {
        transaksi::create([
            'user_id' => 1,   // relasi ke user 1
            'total_harga' => 50000,
            'status_pembayaran' => 'pending',
            'metode_pembayaran' => 'credit card',
        ]);

        transaksi::create([
            'user_id' => 2,
            'total_harga' => 75000,
            'status_pembayaran' => 'paid',
            'metode_pembayaran' => 'bank transfer',
        ]);
    }
}
