<x-guest-layout title="Masuk" :show-header-logo="false">
    <div class="mb-6 text-center">
        <!-- Logo Departemen ESL -->
        <div class="flex justify-center mb-5">
            <a href="{{ route('portal.index') }}" class="inline-flex items-center justify-center group transition-transform active:scale-[0.98] rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <img src="{{ asset('images/logo_esl.png') }}" alt="Departemen Ekonomi Sumberdaya & Lingkungan" width="220" height="52"
                    class="h-12 sm:h-14 w-auto max-w-[260px] sm:max-w-[300px] object-contain drop-shadow-sm group-hover:opacity-90 transition-opacity">
            </a>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Masuk ke Akun</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1">Gunakan akun civitas untuk mengakses sistem sarpras ESL</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Alamat Email IPB <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="nama@apps.ipb.ac.id"
                    class="w-full pl-10 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('email') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
            </div>
            @error('email')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Kata Sandi <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative" x-data="{ show: false }">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full pl-10 pr-12 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('password') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
                <button type="button" @click="show = !show"
                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 my-auto w-11 h-11 flex items-center justify-center text-[#495465] hover:text-[#181B21] rounded-r-xl transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <x-heroicon-o-eye x-show="!show" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="show" class="w-4 h-4" x-cloak />
                </button>
            </div>
            @error('password')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between gap-2 pt-1">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-[#DEE2E7] text-[#120F8B] focus:ring-[#120F8B]/20 accent-[#120F8B] cursor-pointer">
                <label for="remember_me" class="ms-2 text-xs text-[#495465] font-medium cursor-pointer select-none hover:text-[#181B21]">
                    Ingat saya di perangkat ini
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-[#120F8B] hover:underline font-semibold transition-colors shrink-0 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Masuk ke Akun</span>
                <x-heroicon-o-arrow-right class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </div>

        <!-- Register Link -->
        <div class="pt-4 border-t border-[#DEE2E7] text-center text-xs text-[#495465]">
            Belum memiliki akun civitas?
            <a href="{{ route('register') }}" class="text-[#120F8B] font-bold hover:underline ms-1 transition-colors rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                Daftar sekarang
            </a>
        </div>
    </form>
</x-guest-layout>
