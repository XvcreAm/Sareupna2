<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penggunas;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunas = Penggunas::paginate(10);
        return view('admin.pengguna.index', compact('penggunas'));
    }

    public function destroy($id)
    {
        $produk = Penggunas::findOrFail($id);
        $produk->delete();

        return redirect()->route('pengguna.index')->with('success','Produk berhasil dihapus');
    }
}
