@extends('layouts.katalog')

@section('content')
@php
    $steps = [
        'menunggu_pembayaran' => 'Menunggu Bayar',
        'diproses'            => 'Diproses Toko',
        'siap_diambil'        => 'Siap Diambil',
        'selesai'             => 'Selesai',
    ];
    $statusKeys = array_keys($steps);
    $currentIndex = array_search($pesanan->status_pesanan, $statusKeys);
    $isCancelled = in_array($pesanan->status_pesanan, ['dibatalkan', 'batal', 'expired', 'gagal']);

    $badgeClass = match($pesanan->status_pesanan) {
        'menunggu_pembayaran' => 'bg-[#FEF6E7] text-[#9A5B13] border-[#F6DFB7]',
        'diproses'            => 'bg-[#EEF4FA] text-[#1E4F7A] border-[#CEE0F0]',
        'siap_diambil', 'selesai' => 'bg-[#EAF2EE] text-[#1F4E3D] border-[#CBE0D6]',
        default               => 'bg-[#FEF2EE] text-[#9A3412] border-[#F6CEC2]',
    };
@endphp

<div class="max-w-2xl mx-auto space-y-5">
    <!-- Link kembali di atas -->
    <div class="flex items-center justify-between text-xs font-semibold">
        <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-1.5 text-[#57534E] hover:text-[#1F4E3D] transition-colors">
            ← Kembali ke Katalog
        </a>
        <a href="{{ route('pelanggan.pesanan') }}" class="text-[#1F4E3D] hover:underline">
            Lihat Riwayat Pesanan →
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-[#EAF2EE] border border-[#CBE0D6] text-[#1F4E3D] text-sm font-medium flex items-center gap-2.5">
            <span class="w-5 h-5 rounded-full bg-[#1F4E3D] text-white text-xs flex items-center justify-center shrink-0">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#E6E2DA] shadow-[0_4px_24px_rgba(28,25,23,0.04)] overflow-hidden">
        <!-- Header Invoice -->
        <div class="p-6 sm:p-8 border-b border-[#F0EDE7] bg-[#FAF9F6]">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#78716C]">Invoice Pesanan TokCer</span>
                    <h1 class="mt-1 text-xl sm:text-2xl font-extrabold text-[#1C1917] tracking-tight tabular-nums">
                        {{ $pesanan->no_pesanan }}
                    </h1>
                    <p class="text-xs text-[#57534E] mt-1.5">
                        Pemesan: <strong class="text-[#1C1917]">{{ $pesanan->pelanggan->nama }}</strong>
                        <span class="mx-1.5 text-[#D6D1C7]">•</span>
                        {{ \Carbon\Carbon::parse($pesanan->tanggal)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                    </p>
                </div>

                <span class="self-start px-3 py-1 text-[11px] font-bold rounded-full border {{ $badgeClass }}">
                    {{ strtoupper(str_replace('_', ' ', $pesanan->status_pesanan)) }}
                </span>
            </div>

            <!-- Stepper Status Pesanan -->
            @if(!$isCancelled && $currentIndex !== false)
                <div class="mt-6 pt-5 border-t border-[#ECE8E1] grid grid-cols-4 gap-2">
                    @foreach($steps as $key => $label)
                        @php $idx = array_search($key, $statusKeys); @endphp
                        <div class="space-y-1.5">
                            <div class="h-1.5 rounded-full {{ $idx <= $currentIndex ? 'bg-[#1F4E3D]' : 'bg-[#E6E2DA]' }}"></div>
                            <p class="text-[10px] sm:text-[11px] font-semibold leading-tight {{ $idx <= $currentIndex ? 'text-[#1F4E3D]' : 'text-[#A8A29E]' }}">
                                {{ $label }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Daftar Barang -->
        <div class="p-6 sm:p-8 space-y-6">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#78716C] mb-3">Rincian Belanja</h2>
                <div class="divide-y divide-[#F0EDE7]">
                    @foreach($pesanan->detail as $det)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-start justify-between gap-4 text-sm">
                            <div class="min-w-0">
                                <p class="font-bold text-[#1C1917] leading-snug">{{ $det->kemasan->barang->nama_barang }}</p>
                                <p class="text-xs text-[#78716C] mt-0.5 tabular-nums">
                                    {{ $det->qty }} × {{ $det->kemasan->nama_kemasan }}
                                    (Rp {{ number_format($det->harga_satuan, 0, ',', '.') }})
                                </p>
                            </div>
                            <div class="font-bold text-[#1C1917] tabular-nums whitespace-nowrap">
                                Rp {{ number_format($det->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 pt-4 border-t border-[#E6E2DA] flex items-center justify-between">
                    <span class="text-sm font-bold text-[#57534E]">Total Pembayaran</span>
                    <span class="text-2xl font-extrabold text-[#1F4E3D] tabular-nums tracking-tight">
                        Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Area Pembayaran -->
            @if($pesanan->status_pesanan === 'menunggu_pembayaran')
                @php
                    $snapToken = $pesanan->pembayaran->referensi_gateway ?? '';
                    $isRealMidtrans = $snapToken && !str_starts_with($snapToken, 'SIMULASI-');
                @endphp

                <div class="p-5 rounded-2xl bg-[#FAF9F6] border border-[#E6E2DA] space-y-3">
                    <p class="text-xs text-[#57534E] leading-relaxed">
                        Silakan selesaikan pembayaran non-tunai agar pesanan Anda segera disiapkan oleh toko.
                    </p>

                    @if($isRealMidtrans)
                        <button type="button" id="pay-button" class="w-full py-3.5 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white font-bold rounded-xl text-sm shadow-sm transition-all">
                            Bayar Sekarang (QRIS / Virtual Account / E-Wallet)
                        </button>
                    @endif

                    <!-- Tombol Fallback Sinkronisasi Lokal -->
                    <form id="form-konfirmasi-lunas" action="{{ route('pelanggan.simulasi-bayar', $pesanan->id_pesanan) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 {{ $isRealMidtrans ? 'bg-white border border-[#E6E2DA] text-[#57534E] hover:bg-[#F1EFEA] hover:text-[#1C1917]' : 'bg-[#1F4E3D] text-white hover:bg-[#183E30]' }} font-semibold rounded-xl text-xs transition-colors">
                            {{ $isRealMidtrans ? '✓ Sudah Bayar? Konfirmasi Pembayaran' : 'Konfirmasi Pembayaran Lunas' }}
                        </button>
                    </form>

                    <p class="text-[11px] text-center text-[#78716C]">
                        Pembayaran diproses aman melalui Midtrans.
                    </p>
                </div>

                @if($pesanan->status_pesanan === 'menunggu_pembayaran' && request()->has('order_id'))
                    <script>
                        // Beri jeda 1.5 detik agar status DANA di server Midtrans sempat berubah ke settlement
                        setTimeout(() => {
                            window.location.href = "{{ route('pelanggan.invoice', $pesanan->id_pesanan) }}";
                        }, 1500);
                    </script>
                @endif

                @if($isRealMidtrans)
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
                    <script type="text/javascript">
                        document.getElementById('pay-button').onclick = function () {
                            window.snap.pay('{{ $snapToken }}', {
                                onSuccess: function (result) {
                                    document.getElementById('form-konfirmasi-lunas').submit();
                                },
                                onPending: function (result) {
                                    // Langsung reload ke halaman invoice agar showInvoice() cek status terbaru ke API Midtrans
                                    window.location.href = "{{ route('pelanggan.invoice', $pesanan->id_pesanan) }}";
                                },
                                onError: function (result) {
                                    alert("Pembayaran gagal, silakan coba kembali.");
                                },
                                onClose: function () {
                                    // Kalau popup ditutup setelah bayar di DANA, tetap cek status ke server
                                    window.location.href = "{{ route('pelanggan.invoice', $pesanan->id_pesanan) }}";
                                }
                            });
                        };
                    </script>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
