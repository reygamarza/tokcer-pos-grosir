<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-[#1F4E3D] text-white flex items-center justify-center font-extrabold text-sm tracking-tight shrink-0 shadow-sm">
                TC
            </div>
            <div class="leading-tight">
                <span class="block text-base font-extrabold text-[#1F4E3D] tracking-tight">TOKCER</span>
                <span class="block text-[11px] font-medium text-[#78716C]">Kelontong & Grosir</span>
            </div>
        </div>

        <h1 class="text-xl font-extrabold text-[#1C1917] tracking-tight">Daftar Akun Pelanggan</h1>
        <p class="text-xs text-[#78716C] mt-1">Buat akun untuk memesan barang secara online di katalog TokCer.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
        @csrf

        <!-- Nama Lengkap / Nama Warung -->
        <div>
            <label for="name" class="block text-xs font-semibold text-[#57534E] mb-1">Nama Lengkap / Nama Warung *</label>
            <input
                id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                placeholder="Contoh: Warung Sembako Barokah"
                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
            >
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-[#9A3412]" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Username -->
            <div>
                <label for="username" class="block text-xs font-semibold text-[#57534E] mb-1">Username *</label>
                <input
                    id="username" type="text" name="username" value="{{ old('username') }}" required
                    placeholder="warung_barokah"
                    class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                >
                <x-input-error :messages="$errors->get('username')" class="mt-1 text-xs text-[#9A3412]" />
            </div>

            <!-- No. HP / WhatsApp -->
            <div>
                <label for="kontak" class="block text-xs font-semibold text-[#57534E] mb-1">No. HP / WhatsApp *</label>
                <input
                    id="kontak" type="text" name="kontak" value="{{ old('kontak') }}" required
                    placeholder="0812xxxxxxxx"
                    class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 tabular-nums"
                >
                <x-input-error :messages="$errors->get('kontak')" class="mt-1 text-xs text-[#9A3412]" />
            </div>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#57534E] mb-1">Email *</label>
            <input
                id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="nama@email.com"
                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-[#9A3412]" />
        </div>

        <!-- Alamat -->
        <div>
            <label for="alamat" class="block text-xs font-semibold text-[#57534E] mb-1">Alamat Pengiriman *</label>
            <input
                id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" required
                placeholder="Jl. Contoh No. 12, Bandung"
                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
            >
            <x-input-error :messages="$errors->get('alamat')" class="mt-1 text-xs text-[#9A3412]" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-[#57534E] mb-1">Kata Sandi *</label>
                <input
                    id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="Min. 8 karakter"
                    class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-[#9A3412]" />
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#57534E] mb-1">Ulangi Sandi *</label>
                <input
                    id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="Ulangi sandi"
                    class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15"
                >
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-[#9A3412]" />
            </div>
        </div>

        <button
            type="submit"
            class="w-full py-3 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all mt-2"
        >
            Daftar Sekarang
        </button>

        <p class="pt-3 text-center text-xs text-[#78716C] border-t border-[#F0EDE7]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-[#1F4E3D] hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
