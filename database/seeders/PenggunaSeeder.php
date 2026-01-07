<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\penggunas;

class PenggunaSeeder extends Seeder
{
   public function run()
    {
        penggunas::create([
            'name' => 'Test User 1',
            'email' => 'test1@example.com',
            'password' => bcrypt('123456'),
            'alamat' => 'Jl. Merdeka No.1',
            'no_hp' => '081234567890',
            'role' => 'user',
        ]);

        penggunas::create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
            'password' => bcrypt('11112222121'),
            'alamat' => 'Jl. Sudirman No.2',
            'no_hp' => '089876543210',
            'role' => 'admin',
        ]);

        penggunas::create([
            'name' => 'adomin',
            'email' => 'admin@example.com',
            'password' => bcrypt('adomin123'),
            'alamat' => 'Jl. Gatot Subroto No.3',
            'no_hp' => '087654321098',
            'role' => 'admin',
        ]);
    }
}
