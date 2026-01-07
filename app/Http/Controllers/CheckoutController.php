<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Midtrans\Snap;
use Midtrans\Config;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $user = Auth::user();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('user.checkout.index', compact('cart', 'total', 'user'));
    }

    public function processMidtrans(Request $request)
    {
        $cart = session()->get('cart', []);
        if (!$cart) {
            return response()->json(['error' => 'Keranjang kosong'], 400);
        }

        $total = 0;
        foreach ($cart as $item) {
            // Pastikan total dihitung menggunakan integer untuk mencegah float/string error
            $total += (int) $item['harga'] * (int) $item['qty'];
        }
        
        $user = Auth::user();

        try {
            // Mulai transaksi database
            DB::beginTransaction();
            
            // 1. Simpan Transaksi dan Detail ke DB
            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'total_harga' => $total,
                'status_pembayaran' => 'pending',
                'metode_pembayaran' => 'midtrans',
                'tanggal_transaksi' => now(),
            ]);
            
            // Simpan detail transaksi
            foreach ($cart as $produkId => $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->transaksi_id,
                    'produk_id' => $produkId,
                    'jumlah' => (int) $item['qty'],
                    'subtotal' => (int) $item['harga'] * (int) $item['qty'],
                ]);
            }

            // 2. MIDTRANS CONFIG
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // 3. SIAPKAN ITEM DETAILS (Daftar Produk)
            $item_details = array_map(function ($item, $produkId) {
                return [
                    'id' => $produkId,
                    'price' => (int) $item['harga'],
                    'quantity' => (int) $item['qty'],    
                    'name' => $item['nama_produk'] ?? 'Produk Belanja',
                ];
            }, $cart, array_keys($cart));
            
            // 4. SIAPKAN PAYLOAD AKHIR (DATA UNTUK SNAP)
            $params = [
                'transaction_details' => [
                    'order_id' => (string) $transaksi->transaksi_id,
                    'gross_amount' => (int) $total,
                ],
                // Kunci item_details sudah benar
                'item_details' => $item_details, 
                
                // Kunci customer_details sudah benar, dengan fallback untuk data null
                'customer_details' => [
                    'first_name' => $user->name ?? 'Pelanggan',
                    'email' => $user->email ?? 'no_email@example.com',
                    'phone' => $user->no_hp ?? '081234567890',
                    
                    // Alamat
                    'billing_address' => [ 
                        'first_name' => $user->name ?? 'Pelanggan',
                        'phone' => $user->no_hp ?? '081234567890',
                        'address' => $user->alamat ?? 'Alamat Tidak Terisi', 
                        'city' => $user->alamat ?? 'Kota Tidak Terisi', 
                        'country_code' => 'IDN',
                    ],
                ],
            ];
            
            // 5. Generate snap token
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Update token, clear cart
            $transaksi->snap_token = $snapToken;
            $transaksi->save(); 
            
            session()->forget('cart'); 
            
            DB::commit();

            // Kembalikan Snap Token dalam format JSON
            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $transaksi->transaksi_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Midtrans Snap Failed: ' . $e->getMessage()); 
            
            // 🚨 KUNCI DEBUGGING: Mengirim pesan error internal Midtrans ke frontend
            return response()->json([
                'error' => 'Gagal membuat token pembayaran. Pesan Midtrans: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Fungsi process yang lama sudah diubah menjadi processMidtrans, ini hanya fallback
    public function process(Request $request) {
        return redirect()->route('checkout.index')->with('error', 'Metode POST form langsung tidak didukung. Gunakan AJAX.');
    }
}   