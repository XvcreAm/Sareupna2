<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class CallbackController extends Controller
{
    public function handle(Request $request)
    {
        $notif = $request->all();

        $order_id = $notif['order_id'] ?? null;
        $status = $notif['transaction_status'] ?? null;

        $transaksi = Transaksi::where('transaksi_id', $order_id)->first();

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        if ($status == 'settlement') {
            $transaksi->update([
                'status_pembayaran' => 'paid'
            ]);
        } elseif ($status == 'pending') {
            $transaksi->update([
                'status_pembayaran' => 'pending'
            ]);
        } elseif ($status == 'cancel' || $status == 'expire') {
            $transaksi->update([
                'status_pembayaran' => 'failed'
            ]);
        }

        return response()->json(['message' => 'Callback processed']);
    }
}
