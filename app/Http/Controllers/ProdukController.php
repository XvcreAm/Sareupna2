<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

public function store(Request $request)
{
    $request->validate([
        'nama_produk' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048', // multiple image
    ]);

    $paths = []; // menampung semua gambar

    if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $file) {
            $paths[] = $file->store('produk', 'public');
        }
    }

    Produk::create([
        'nama_produk' => $request->nama_produk,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'gambar' => json_encode($paths), // simpan JSON ke kolom yang sama
    ]);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
}
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.edit', compact('produk'));
    }


    public function update(Request $request, $id)
{
    $request->validate([
        'nama_produk' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $produk = Produk::findOrFail($id);

    // Decode gambar lama (jika ada)
    $gambarLama = json_decode($produk->gambar, true) ?? [];

    $gambarBaru = [];

    // Jika user upload gambar baru
    if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $file) {
            $gambarBaru[] = $file->store('produk', 'public');
        }
    }

    // Jika tidak upload gambar baru → tetap pakai gambar lama
    $semuaGambar = !empty($gambarBaru) ? $gambarBaru : $gambarLama;

    // Update data produk
    $produk->update([
        'nama_produk' => $request->nama_produk,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'gambar' => json_encode($semuaGambar),
    ]);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
}


    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success','Produk berhasil dihapus');
    }
}
