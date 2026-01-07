<?php

namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function blmlogin()
    {
        $produk = Produk::all();
        return view('user.welcome', compact('produk'));
        // return('hai');
    }

    public function sdhlogin()
    {
        $produk = Produk::all();
        return view('user.home', compact('produk'));
    }
}
