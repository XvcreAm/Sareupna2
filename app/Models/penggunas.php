<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Penggunas extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'id';
    protected $table = 'penggunas';
    protected $fillable = [
        'name',
        'email',
        'password',
        'alamat',
        'no_hp',
        'role',
        'tanggal_dibuat'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'user_id', 'id');
    }
}
