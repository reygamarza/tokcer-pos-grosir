<x-app-layout>
    @section('title', 'Kelola Pengguna & Hak Akses Karyawan')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI (1/3): FORM TAMBAH KARYAWAN BARU -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="text-base font-bold text-slate-800 mb-1">Tambah Akun Karyawan</h2>
            <p class="text-xs text-slate-500 border-b pb-3 mb-4">Buat akun login baru untuk Kasir, Gudang, atau Finance (FR-23).</p>

            <form action="{{ route('owner.users.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina Sari" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Username Login *</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Contoh: kasir_rina" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="rina@tokcer.test" required class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Peran / Hak Akses (Role) *</label>
                    <select name="role" required class="w-full rounded-lg border-slate-300">
                        <option value="Kasir">Kasir (Operator POS)</option>
                        <option value="Gudang">Petugas Gudang (Stok & Kulakan)</option>
                        <option value="Finance">Tim Keuangan (Utang-Piutang & Laporan)</option>
                        <option value="Owner">Pemilik Toko (Akses Penuh)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kata Sandi Awal (Min. 6 Karakter) *</label>
                    <input type="password" name="password" placeholder="••••••••" required class="w-full rounded-lg border-slate-300">
                </div>
                <button type="submit" class="w-full py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 mt-2">
                    + Buat Akun Karyawan
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN (2/3): DAFTAR AKUN INTERNAL TOKO -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
            <h2 class="text-base font-bold text-slate-800 mb-1">Daftar Akun Pengguna Internal</h2>
            <p class="text-xs text-slate-500 border-b pb-3 mb-4">Atur perubahan jabatan/role atau nonaktifkan akun karyawan yang sudah tidak bekerja.</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                            <th class="py-2.5 px-3 font-semibold">Nama & Username</th>
                            <th class="py-2.5 px-3 font-semibold">Ubah Peran (RBAC)</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Status Akun</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($users as $u)
                        <tr class="{{ $u->status_akun === 'nonaktif' ? 'opacity-50 bg-slate-50' : '' }}">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-800">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $u->username }} • {{ $u->email }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <form action="{{ route('owner.users.update-role', $u->id) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf @method('PATCH')
                                    <select name="role" class="rounded border-slate-300 text-xs py-1">
                                        @foreach($roles as $r)
                                            <option value="{{ $r->name }}" {{ $u->hasRole($r->name) ? 'selected' : '' }}>
                                                {{ $r->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 bg-slate-800 text-white text-xs rounded hover:bg-slate-700">Simpan</button>
                                </form>
                            </td>
                            <td class="py-3 px-3 text-center">
                                @if($u->status_akun === 'aktif')
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Aktif</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('owner.users.toggle-status', $u->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs px-2.5 py-1 rounded border {{ $u->status_akun === 'aktif' ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                                            {{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
