<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class DetailProdukController extends Controller
{
    public function detail()
    {
        $produk = Produk::all();
        return view('user.detail', compact('produk'));
    }
}
