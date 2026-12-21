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

        <h1 class="text-xl font-extrabold text-[#1C1917] tracking-tight">Masuk ke Sistem</h1>
        <p class="text-xs text-[#78716C] mt-1">Gunakan akun staf atau pelanggan TokCer untuk melanjutkan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 p-3 rounded-xl bg-[#EAF2EE] border border-[#CBE0D6] text-[#1F4E3D] text-xs font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#57534E] mb-1.5">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@tokcer.test"
                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 transition-all"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-[#9A3412]" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-[#57534E]">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-[11px] font-semibold text-[#1F4E3D] hover:underline" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] pl-3.5 pr-10 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 transition-all"
                >
                <button
                    type="button"
                    onclick="togglePassword('password', this)"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#78716C] hover:text-[#1F4E3D] focus:outline-none"
                    aria-label="Lihat atau sembunyikan kata sandi"
                >
                    <svg class="icon-open w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg class="icon-closed w-4 h-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-[#9A3412]" />
        </div>

        <button
            type="submit"
            class="w-full py-3 px-4 bg-[#1F4E3D] hover:bg-[#183E30] active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-sm transition-all mt-2"
        >
            Masuk
        </button>

        @if (Route::has('register'))
            <p class="pt-3 text-center text-xs text-[#78716C] border-t border-[#F0EDE7]">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="font-bold text-[#1F4E3D] hover:underline">Daftar di sini</a>
            </p>
        @endif
    </form>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            btn.querySelector('.icon-open').classList.toggle('hidden', isPassword);
            btn.querySelector('.icon-closed').classList.toggle('hidden', !isPassword);
        }
    </script>
</x-guest-layout>
