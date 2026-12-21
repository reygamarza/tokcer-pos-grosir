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
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-xl border border-[#E6E2DA] bg-[#FAF9F6] px-3.5 py-2.5 text-sm text-[#1C1917] placeholder:text-[#A8A29E] focus:bg-white focus:border-[#1F4E3D] focus:ring-2 focus:ring-[#1F4E3D]/15 transition-all"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-[#9A3412]" />
        </div>

        <!-- Remember Me -->
        {{-- <div class="flex items-center justify-between pt-0.5">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-[#D6D1C7] text-[#1F4E3D] shadow-sm focus:ring-[#1F4E3D]/20"
                    name="remember"
                >
                <span class="text-xs font-medium text-[#57534E]">Ingat saya di perangkat ini</span>
            </label>
        </div> --}}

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
</x-guest-layout>
