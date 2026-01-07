<?php

namespace App\Http\Controllers;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DaftarRiwayatController extends Controller
{
    public function riwayat()
    {
    $transaksi = auth()->user()->transaksi()->with('detailTransaksi.produk')->paginate(5);

    return view('user.riwayat', compact('transaksi'));
    }
}
