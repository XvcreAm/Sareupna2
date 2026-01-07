<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    // Menampilkan halaman cart
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.cart.keranjang', compact('cart'));
    }


    public function add(Request $request, $id)
    {

    $qty = $request->input('qty');

    if (!$qty) {
        return back()->with('error', 'Qty tidak ditemukan');
    }

    $produk = Produk::findOrFail($id);

    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
    // 💡 SOLUSI: Pastikan key 'qty' ada, jika tidak, inisialisasi dengan 0.
    if (!isset($cart[$id]['qty'])) {
        $cart[$id]['qty'] = 0;
    }
    
    // Sekarang aman untuk menambahkan kuantitas
    $cart[$id]['qty'] += $qty; 
    
} else {
    // ... (kode penambahan item baru Anda)
    $cart[$id] = [
        'nama_produk' => $produk->nama_produk,
        'harga' => $produk->harga,
        'qty' => $qty, // Disini Anda inisialisasi dengan benar
        'gambar' => $produk->gambar,
    ];
}
    session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    // Update jumlah item di cart
    public function update(Request $request, $id)
    {
    $cart = session()->get('cart');

    if(isset($cart[$id])) {
        $cart[$id]['qty'] = $request->qty;
        session()->put('cart', $cart);
    }

    return redirect()->route('cart.index');
    }

    // Hapus item dari cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang');
    }
}

