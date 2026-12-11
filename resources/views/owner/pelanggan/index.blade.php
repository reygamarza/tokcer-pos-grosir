<x-app-layout>
    @section('title', 'Kelola Pelanggan & Plafon Kredit (Bon)')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="text-base font-bold text-slate-800 mb-1">Tambah Pelanggan Langganan</h2>
            <p class="text-xs text-slate-500 border-b pb-3 mb-4">Daftarkan warung/pelanggan tetap beserta batas plafon bon (FR-11).</p>

            <form action="{{ route('owner.pelanggan.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Pelanggan / Warung *</label>
                    <input type="text" name="nama" placeholder="Contoh: Warung Sembako Mang Ujang" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="kontak" placeholder="0812..." class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" placeholder="Alamat pelanggan..." class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Izin Transaksi Bon / Kredit *</label>
                    <select name="status_kredit" class="w-full rounded-lg border-slate-300">
                        <option value="diizinkan">Diizinkan Bon</option>
                        <option value="tidak">Tidak Diizinkan (Tunai Saja)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Plafon Batas Kredit (Rp) *</label>
                    <input type="number" name="batas_kredit" value="2000000" min="0" required class="w-full rounded-lg border-slate-300">
                </div>
                <button type="submit" class="w-full py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700">
                    + Simpan Pelanggan
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="text-base font-bold text-slate-800 mb-4 border-b pb-2">Daftar Pelanggan & Sisa Plafon Kredit</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b text-slate-600">
                            <th class="py-2.5 px-3">Pelanggan</th>
                            <th class="py-2.5 px-3 text-right">Piutang Aktif</th>
                            <th class="py-2.5 px-3">Atur Izin & Plafon Kredit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($pelanggans as $plg)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-800">{{ $plg->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $plg->kontak ?? '-' }} • {{ $plg->alamat ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-right font-bold text-rose-600">
                                Rp {{ number_format($plg->totalPiutangAktif(), 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                <form action="{{ route('owner.pelanggan.update-kredit', $plg->id_pelanggan) }}" method="POST" class="flex flex-wrap items-center gap-1.5 text-xs">
                                    @csrf @method('PATCH')
                                    <select name="status_kredit" class="rounded border-slate-300 text-xs py-1">
                                        <option value="diizinkan" {{ $plg->status_kredit === 'diizinkan' ? 'selected' : '' }}>Bisa Bon</option>
                                        <option value="tidak" {{ $plg->status_kredit === 'tidak' ? 'selected' : '' }}>Blokir Bon</option>
                                    </select>
                                    <input type="number" name="batas_kredit" value="{{ (int)$plg->batas_kredit }}" class="w-28 rounded border-slate-300 text-xs py-1 text-right">
                                    <button type="submit" class="px-2.5 py-1 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
