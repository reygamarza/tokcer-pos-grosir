<?php

namespace App\Livewire\Katalog;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\KemasanBarang;
use App\Models\Pelanggan;
use App\Models\PesananOnline;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Services\HargaGrosirService;
use App\Services\StokService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Midtrans\Config;
use Midtrans\Snap;
use Exception;

class WebKatalog extends Component
{
    public string $search = '';
    public string $kategoriFilter = '';
    public array $cart = [];
    public string $catatan = '';
    public bool $showCart = false;

    public function tambahKeranjang(int $idKemasan)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Auth::check() || !$user->hasRole('Pelanggan')) {
            session()->flash('error_katalog', 'Silakan login menggunakan akun Pelanggan terlebih dahulu untuk memesan online.');
            return;
        }

        $qtyBaru = isset($this->cart[$idKemasan]) ? $this->cart[$idKemasan]['qty'] + 1 : 1;
        $this->updateQty($idKemasan, $qtyBaru);
        $this->showCart = true;
    }

    public function updateQty(int $idKemasan, int|string|null $qtyBaru)
    {
        if ($qtyBaru === '' || $qtyBaru === null) {
            return;
        }

        $qty = (int) $qtyBaru;

        if ($qty <= 0) {
            unset($this->cart[$idKemasan]);
            return;
        }

        $hargaService = app(HargaGrosirService::class);
        $hasil = $hargaService->hitungHarga($idKemasan, $qty);

        $kemasan = KemasanBarang::with('barang')->findOrFail($idKemasan);
        if ($kemasan->barang->stok_saat_ini < $hasil['total_satuan_dasar']) {
            session()->flash('error_katalog', "Stok {$kemasan->barang->nama_barang} tidak mencukupi.");
            return;
        }

        $this->cart[$idKemasan] = $hasil;
    }

    public function getTotalBelanjaProperty(): float
    {
        return collect($this->cart)->sum('subtotal');
    }

    public function checkout()
    {
        if (empty($this->cart)) return;

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $pelanggan = Pelanggan::firstOrCreate(
            ['id_pengguna' => $user->id],
            ['nama' => $user->name, 'status_kredit' => 'tidak', 'batas_kredit' => 0]
        );

        try {
            $pesanan = DB::transaction(function () use ($pelanggan) {
                $noPesanan = 'ORD-' . now()->format('Ymd-His') . '-' . rand(10, 99);

                $pesanan = PesananOnline::create([
                    'id_pelanggan'   => $pelanggan->id_pelanggan,
                    'no_pesanan'     => $noPesanan,
                    'tanggal'        => now(),
                    'total'          => $this->totalBelanja,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'catatan'        => $this->catatan,
                ]);

                foreach ($this->cart as $item) {
                    DetailPesanan::create([
                        'id_pesanan'   => $pesanan->id_pesanan,
                        'id_kemasan'   => $item['id_kemasan'],
                        'qty'          => $item['qty'],
                        'harga_satuan' => $item['harga_satuan'],
                        'subtotal'     => $item['subtotal'],
                    ]);
                }

                // Generate Midtrans Snap Token jika Server Key valid (FR-19)
                $snapToken = null;
                $serverKey = config('services.midtrans.server_key');
                if ($serverKey && !str_contains($serverKey, 'ISI_SERVER_KEY')) {
                    Config::$serverKey = $serverKey;
                    Config::$isProduction = config('services.midtrans.is_production');
                    Config::$isSanitized = true;
                    Config::$is3ds = true;

                    $params = [
                        'transaction_details' => [
                            'order_id'     => $noPesanan,
                            'gross_amount' => (int) $this->totalBelanja,
                        ],
                        'customer_details' => [
                            'first_name' => $pelanggan->nama,
                            'email'      => Auth::user()->email,
                        ],
                        'callbacks' => [
                            'finish' => route('pelanggan.invoice', $pesanan->id_pesanan),
                        ],
                    ];
                    $snapToken = Snap::getSnapToken($params);
                }

                Pembayaran::create([
                    'id_pesanan'        => $pesanan->id_pesanan,
                    'tanggal'           => now(),
                    'nominal'           => $this->totalBelanja,
                    'metode'            => 'midtrans_snap',
                    'status_pembayaran' => 'pending',
                    'referensi_gateway' => $snapToken ?? 'SIMULASI-' . $noPesanan,
                ]);

                return $pesanan;
            });

            $this->reset(['cart', 'catatan', 'showCart']);
            return redirect()->route('pelanggan.invoice', $pesanan->id_pesanan);

        } catch (Exception $e) {
            session()->flash('error_katalog', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $barangs = Barang::with(['kategori', 'kemasan.aturanGrosir'])
            ->where('status_aktif', true)
            ->when($this->search, fn($q) => $q->where('nama_barang', 'like', '%' . $this->search . '%'))
            ->when($this->kategoriFilter, fn($q) => $q->where('id_kategori', $this->kategoriFilter))
            ->get();

        return view('livewire.katalog.web-katalog', [
            'barangs'   => $barangs,
            'kategoris' => KategoriBarang::all(),
        ])->layout('layouts.katalog');
    }
}
