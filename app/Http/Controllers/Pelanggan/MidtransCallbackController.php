<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PesananOnline;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MidtransCallbackController extends Controller
{
    public function showInvoice(Request $request, PesananOnline $pesanan)
    {
        $pesanan->load(['pelanggan', 'detail.kemasan.barang', 'pembayaran']);

        if ($pesanan->status_pesanan === 'menunggu_pembayaran') {
            $isLunas = in_array($request->query('transaction_status'), ['capture', 'settlement']);

            // Cek langsung ke API Midtrans hanya jika user baru balik dari halaman pembayaran
            if (!$isLunas && $request->has('order_id') && $pesanan->no_pesanan) {
                try {
                    $baseUrl = config('services.midtrans.is_production')
                        ? 'https://api.midtrans.com'
                        : 'https://api.sandbox.midtrans.com';

                    $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                        ->withBasicAuth(config('services.midtrans.server_key'), '')
                        ->get("{$baseUrl}/v2/{$pesanan->no_pesanan}/status");

                    if ($response->successful() && in_array($response->json('transaction_status'), ['capture', 'settlement'])) {
                        $isLunas = true;
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika transaksi belum ada di Midtrans
                }
            }

            if ($isLunas) {
                $this->tandaiLunasDanPotongStok($pesanan);

                return redirect()
                    ->route('pelanggan.invoice', $pesanan->id_pesanan)
                    ->with('success', 'Pembayaran digital terverifikasi! Pesanan sedang diproses toko & stok otomatis diperbarui.');
            }
        }

        return view('pelanggan.invoice', compact('pesanan'));
    }

    // Daftar Riwayat Pesanan Pelanggan
    public function indexPesanan()
    {
        $pesanans = PesananOnline::with('pembayaran')
            ->whereHas('pelanggan', fn($q) => $q->where('id_pengguna', Auth::id()))
            ->latest('id_pesanan')
            ->get();

        return view('pelanggan.pesanan', compact('pesanans'));
    }

    // Webhook Notification dari REST API Midtrans (FR-19 & NFR-12)
    public function webhook(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pesanan = PesananOnline::where('no_pesanan', $request->order_id)->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if (in_array($request->transaction_status, ['capture', 'settlement'])) {
            $this->tandaiLunasDanPotongStok($pesanan);
        }

        return response()->json(['status' => 'ok']);
    }

    // Endpoint Simulasi Konfirmasi Bayar (untuk testing lokal di Laragon tanpa ngrok)
    public function simulasiBayarSukses(PesananOnline $pesanan)
    {
        $this->tandaiLunasDanPotongStok($pesanan);
        return back()->with('success', 'Pembayaran digital terverifikasi! Pesanan sedang diproses toko & stok otomatis diperbarui.');
    }

    private function tandaiLunasDanPotongStok(PesananOnline $pesanan): void
    {
        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') return;

        DB::transaction(function () use ($pesanan) {
            $stokService = app(StokService::class);

            $pesanan->update(['status_pesanan' => 'diproses']);

            if ($pesanan->pembayaran) {
                $pesanan->pembayaran->update([
                    'status_pembayaran' => 'berhasil',
                    'tanggal'           => now(),
                ]);
            }

            foreach ($pesanan->detail as $det) {
                $qtyDasar = $det->qty * $det->kemasan->isi_per_kemasan;
                $stokService->kurangiStok(
                    $det->kemasan->id_barang,
                    $qtyDasar,
                    'pesanan_online',
                    $pesanan->id_pesanan,
                    $pesanan->pelanggan->id_pengguna ?? 1
                );
            }
        });
    }
}
