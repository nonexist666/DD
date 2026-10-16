<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\QuotaHistory;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * Membuat Transaksi dan Mendapatkan Snap Token Midtrans
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'paket' => ['required', 'in:5,15,30'], // Pilihan paket kuota: 5, 15, atau 30
        ]);

        $user = auth()->user();

        // Tentukan jumlah kuota dan harga
        $pakets = [
            '5' => ['jumlah' => 5, 'harga' => 50000, 'nama' => 'Paket Hemat (5 Kuota)'],
            '15' => ['jumlah' => 15, 'harga' => 120000, 'nama' => 'Paket Pro (15 Kuota)'],
            '30' => ['jumlah' => 30, 'harga' => 200000, 'nama' => 'Paket Unlimited (30 Kuota)'],
        ];

        $selected = $pakets[$request->paket];
        $orderId = 'TOPUP-'.time().'-'.random_int(1000, 9999);

        // Konfigurasi Midtrans Server Key (Fallback ke dummy key jika belum di-set di .env untuk pengujian)
        $serverKey = config('services.midtrans.server_key') ?? 'SB-Mid-server-dummykey';
        $isProduction = config('services.midtrans.is_production', false);
        $apiUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $selected['harga'],
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '081234567890',
            ],
            'item_details' => [
                [
                    'id' => 'kuota-'.$selected['jumlah'],
                    'price' => $selected['harga'] / $selected['jumlah'],
                    'quantity' => $selected['jumlah'],
                    'name' => $selected['nama'],
                ],
            ],
        ];

        $snapToken = null;

        try {
            // Coba request ke Midtrans API jika server key valid
            if ($serverKey !== 'SB-Mid-server-dummykey' && ! empty($serverKey)) {
                $response = Http::withBasicAuth($serverKey, '')
                    ->post($apiUrl, $payload);

                if ($response->successful()) {
                    $snapToken = $response->json('token');
                }
            }
        } catch (\Exception $e) {
            // Ignore if connection fails, fallback to simulation mode
        }

        // Simpan transaksi ke database
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'jumlah_kuota' => $selected['jumlah'],
            'amount' => $selected['harga'],
            'status' => 'pending',
            'snap_token' => $snapToken ?? 'SIMULATION_TOKEN_'.random_int(10000, 99999),
        ]);

        return back()->with([
            'success' => 'Order pembelian kuota berhasil dibuat!',
            'active_transaction' => $transaction,
        ]);
    }

    /**
     * Webhook Notification dari Midtrans
     */
    public function notification(Request $request)
    {
        $payload = $request->all();
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;

        if (! $orderId) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $transaction = Transaction::where('order_id', $orderId)->first();

        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($transaction->status === 'success') {
            return response()->json(['message' => 'Transaction already processed']);
        }

        $isSuccess = false;

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $isSuccess = true;
            }
        } elseif ($transactionStatus == 'settlement') {
            $isSuccess = true;
        } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $transaction->update(['status' => 'failed']);
        }

        if ($isSuccess) {
            DB::transaction(function () use ($transaction, $paymentType) {
                $transaction->update([
                    'status' => 'success',
                    'payment_type' => $paymentType,
                    'paid_at' => now(),
                ]);

                // Tambah kuota user
                $user = $transaction->user;
                $user->increment('kuota', $transaction->jumlah_kuota);

                // Catat riwayat kuota
                QuotaHistory::create([
                    'user_id' => $user->id,
                    'jumlah' => $transaction->jumlah_kuota,
                    'tipe' => 'penambahan',
                    'keterangan' => 'Pembelian otomatis via Midtrans (Order ID: '.$transaction->order_id.')',
                ]);

                // Catat log aktivitas
                ActivityLog::create([
                    'user_id' => $user->id,
                    'aksi' => 'BUY_QUOTA_SUCCESS',
                    'deskripsi' => "Berhasil membeli {$transaction->jumlah_kuota} kuota via Midtrans. Order: {$transaction->order_id}",
                    'ip_address' => request()->ip(),
                ]);
            });
        }

        return response()->json(['message' => 'Notification processed successfully']);
    }

    /**
     * Simulasi Pembayaran Sukses (Untuk kemudahan testing lokal/sandbox)
     */
    public function simulateSuccess(Transaction $transaction)
    {
        if ($transaction->status === 'success') {
            return back()->with('success', 'Transaksi ini sudah Berhasil sebelumnya.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'success',
                'payment_type' => 'simulation_sandbox',
                'paid_at' => now(),
            ]);

            $user = $transaction->user;
            $user->increment('kuota', $transaction->jumlah_kuota);

            QuotaHistory::create([
                'user_id' => $user->id,
                'jumlah' => $transaction->jumlah_kuota,
                'tipe' => 'penambahan',
                'keterangan' => 'Pembelian otomatis via Simulasi (Order ID: '.$transaction->order_id.')',
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'aksi' => 'BUY_QUOTA_SIMULATION',
                'deskripsi' => "Simulasi sukses membeli {$transaction->jumlah_kuota} kuota. Order: {$transaction->order_id}",
                'ip_address' => request()->ip(),
            ]);
        });

        return back()->with('success', "Pembayaran untuk Order {$transaction->order_id} berhasil disimulasikan! Kuota Anda telah bertambah {$transaction->jumlah_kuota}.");
    }
}
