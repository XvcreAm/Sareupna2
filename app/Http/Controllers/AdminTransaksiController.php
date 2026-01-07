<?php

namespace App\Http\Controllers;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\Caster\TraceStub;

class AdminTransaksiController extends Controller
{
        public function index()
    {
        $transaksi = Transaksi::with('pengguna')->paginate(10);
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success','Transaksi berhasil dihapus');
    }
}
