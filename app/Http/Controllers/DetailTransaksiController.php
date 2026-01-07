<?php

namespace App\Http\Controllers;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    public function detailtransaksi($orderId)
    {
    $transaksi = Transaksi::with('detailTransaksi.produk')
        ->where('transaksi_id', $orderId)
        ->firstOrFail();

    return view('user.detailtransaksi', compact('transaksi'));
    }

}
