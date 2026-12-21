<x-app-layout>
    @section('title', 'Kelola Pengguna & Hak Akses Karyawan')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">

        <!-- KOLOM KIRI: FORM TAMBAH KARYAWAN BARU -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6]">
                <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Tambah Akun Karyawan</h2>
                <p class="text-xs text-[#78716C] mt-0.5">Pilih satu atau beberapa peran untuk setiap akun.</p>
            </div>

            <form action="{{ route('owner.users.store') }}" method="POST" class="p-5 sm:p-6 space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Nama Lengkap *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Rina Sari"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Username Login *</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Contoh: kasir_rina"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Email *</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="rina@tokcer.test"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-2">Peran / Hak Akses (Bisa Lebih Dari 1) *</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($roles as $r)
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] hover:border-[#1F4E3D]/40 cursor-pointer transition-colors">
                                <input
                                    type="checkbox"
                                    name="roles[]"
                                    value="{{ $r->name }}"
                                    {{ in_array($r->name, old('roles', ['Kasir'])) ? 'checked' : '' }}
                                    class="rounded border-[#D6D1C7] text-[#1F4E3D] focus:ring-[#1F4E3D]/20"
                                >
                                <span class="text-xs font-bold text-[#1C1917]">{{ $r->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#57534E] mb-1.5">Kata Sandi Awal (Min. 6 Karakter) *</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all mt-1"
                >
                    + Buat Akun Karyawan
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN: DAFTAR AKUN INTERNAL TOKO -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Daftar Akun Pengguna Internal</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Centang beberapa peran sekaligus jika satu orang merangkap lebih dari satu tugas.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums shrink-0">
                    {{ $users->count() }} Akun
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6">Nama & Username</th>
                            <th class="py-3.5 px-4">Atur Peran (Multi-Role)</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Status Akun</th>
                            <th class="py-3.5 px-6 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($users as $u)
                            <tr class="transition-colors {{ $u->status_akun === 'nonaktif' ? 'opacity-55 bg-[#F4F2ED]/60' : 'hover:bg-[#FAF9F6]/70' }}">
                                <td class="py-4 px-6 align-top">
                                    <div class="font-bold text-[#1C1917]">{{ $u->name }}</div>
                                    <div class="text-xs text-[#78716C] mt-0.5 font-mono">
                                        {{ $u->username }} <span class="text-[#D6D1C7]">•</span> {{ $u->email }}
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <form action="{{ route('owner.users.update-role', $u->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf @method('PATCH')
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @foreach($roles as $r)
                                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-[#E6E2DA] bg-[#FAF9F6] hover:border-[#1F4E3D]/40 cursor-pointer transition-colors">
                                                    <input
                                                        type="checkbox"
                                                        name="roles[]"
                                                        value="{{ $r->name }}"
                                                        {{ $u->hasRole($r->name) ? 'checked' : '' }}
                                                        class="w-3.5 h-3.5 rounded border-[#D6D1C7] text-[#1F4E3D] focus:ring-[#1F4E3D]/20"
                                                    >
                                                    <span class="text-[11px] font-bold text-[#44403C]">{{ $r->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <button
                                            type="submit"
                                            class="px-3 py-1.5 bg-[#1C1917] hover:bg-[#292524] text-white text-xs font-bold rounded-xl transition-colors shrink-0"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </td>

                                <td class="py-4 px-4 text-center whitespace-nowrap align-top">
                                    @if($u->status_akun === 'aktif')
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#EAF2EE] text-[#1F4E3D] border border-[#CBE0D6]">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FEF2EE] text-[#9A3412] border border-[#F6CEC2]">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right whitespace-nowrap align-top">
                                    @if($u->id !== Auth::id())
                                        <form action="{{ route('owner.users.toggle-status', $u->id) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 bg-white border text-xs font-bold rounded-xl transition-colors {{ $u->status_akun === 'aktif' ? 'border-[#F6CEC2] text-[#9A3412] hover:bg-[#FEF2EE]' : 'border-[#CBE0D6] text-[#1F4E3D] hover:bg-[#EAF2EE]' }}"
                                            >
                                                {{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-semibold text-[#A8A29E] italic">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-4 text-center text-xs text-[#A8A29E]">
                                    Belum ada akun karyawan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
