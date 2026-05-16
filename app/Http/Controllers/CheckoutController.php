<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Xendit\Configuration;
use App\Models\Order;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Konfigurasi API Key Xendit
        Configuration::setXenditKey(env('XENDIT_SECRET_KEY'));
    }

    // Menampilkan halaman pemilihan metode pembayaran (Custom UI)
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if(count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $grandTotal = $total + 15000 + ($total * 0.11);

        return view('checkout.index', compact('cart', 'grandTotal'));
    }

    // Memproses pembuatan VA atau QRIS berdasarkan pilihan user
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:BCA,BNI,MANDIRI,QRIS'
        ]);

        $cart = session()->get('cart', []);
        if(count($cart) == 0) {
            return redirect()->route('cart.index');
        }

        // 1. Hitung Total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $total += 15000; // Ongkir
        $total += $total * 0.11; // Pajak 11%

        // 2. Buat External ID unik
        $external_id = 'ORDER-' . Str::upper(Str::random(10));

        // 3. Simpan data awal Order
        $order = Order::create([
            'external_id' => $external_id,
            'total_amount' => $total,
            'payment_status' => 'PENDING',
            'payment_type' => $request->payment_method === 'QRIS' ? 'QRIS' : 'VA',
            'bank_code' => $request->payment_method !== 'QRIS' ? $request->payment_method : null,
        ]);

        try {
            $apiKey = env('XENDIT_SECRET_KEY');

            if ($request->payment_method === 'QRIS') {
                // Generate QRIS via Laravel HTTP Client
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'api-version' => '2022-07-31'
                ])->withBasicAuth($apiKey, '')
                ->post('https://api.xendit.co/qr_codes', [
                    'reference_id' => $external_id,
                    'type' => 'DYNAMIC',
                    'currency' => 'IDR',
                    'amount' => $total,
                ]);
                
                if ($response->failed()) {
                    throw new \Exception($response->body());
                }

                $order->update([
                    'qr_string' => $response->json('qr_string')
                ]);

            } else {
                // Generate Virtual Account via Laravel HTTP Client
                $response = \Illuminate\Support\Facades\Http::withBasicAuth($apiKey, '')
                ->post('https://api.xendit.co/callback_virtual_accounts', [
                    'external_id' => $external_id,
                    'bank_code' => $request->payment_method,
                    'name' => 'IoT Store Customer',
                    'expected_amount' => $total,
                    'is_closed' => true,
                    'is_single_use' => true,
                ]);

                if ($response->failed()) {
                    throw new \Exception($response->body());
                }
                
                $order->update([
                    'va_number' => $response->json('account_number')
                ]);
            }

            // Kosongkan keranjang
            session()->forget('cart');

            // Redirect ke halaman instruksi pembayaran kita sendiri
            return redirect()->route('checkout.payment', $order->external_id);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    // Menampilkan halaman Instruksi Pembayaran (Nomor VA / Barcode QR)
    public function payment($external_id)
    {
        $order = Order::where('external_id', $external_id)->firstOrFail();
        return view('checkout.payment', compact('order'));
    }

    // Fungsi khusus untuk simulasi pembayaran di Test Mode
    public function simulate($external_id)
    {
        $order = Order::where('external_id', $external_id)->firstOrFail();
        $apiKey = env('XENDIT_SECRET_KEY');

        try {
            if ($order->payment_type === 'VA') {
                // Tembak API Simulator Virtual Account Xendit
                \Illuminate\Support\Facades\Http::withBasicAuth($apiKey, '')
                    ->post('https://api.xendit.co/pool_virtual_accounts/simulate_payment', [
                        'bank_code' => $order->bank_code,
                        'bank_account_number' => $order->va_number,
                        'transfer_amount' => $order->total_amount
                    ]);
            } else if ($order->payment_type === 'QRIS') {
                // Tembak API Simulator QRIS Xendit
                \Illuminate\Support\Facades\Http::withBasicAuth($apiKey, '')
                    ->post('https://api.xendit.co/qr_codes/' . $external_id . '/payments/simulate', [
                        'amount' => $order->total_amount
                    ]);
            }
        } catch (\Exception $e) {
            // Abaikan error simulator jika terjadi, tetap lanjutkan proses lokal
        }
        
        // Update status lokal
        $order->update([
            'payment_status' => 'PAID'
        ]);

        return back();
    }
}
