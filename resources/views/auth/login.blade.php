<x-guest-layout title="Masuk" :show-header-logo="false">
    <div class="mb-6 text-center">
        <!-- Logo Departemen ESL -->
        <div class="flex justify-center mb-5">
            <a href="{{ route('portal.index') }}" class="inline-flex items-center justify-center group transition-transform active:scale-98">
                <img src="{{ asset('images/logo_esl.png') }}" alt="Departemen Ekonomi Sumberdaya & Lingkungan"
                    class="h-12 sm:h-14 w-auto max-w-[260px] sm:max-w-[300px] object-contain drop-shadow-xs group-hover:opacity-90 transition-opacity">
            </a>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#0A0E2E] tracking-tight">Masuk ke Akun</h1>
        <p class="text-xs text-[#6C7E75] font-medium mt-1">Gunakan akun civitas untuk mengakses sistem sarpras ESL</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-[#0A0E2E] mb-1.5">
                Alamat Email IPB <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#6C7E75]">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="nama@apps.ipb.ac.id"
                    class="w-full pl-10 pr-3.5 py-2.5 bg-[#F4F6F5] border border-transparent focus:border-[#ffa916] focus:bg-white rounded-xl text-xs sm:text-sm font-medium text-[#0A0E2E] placeholder-[#6C7E75] transition-all outline-hidden {{ $errors->has('email') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
            </div>
            @error('email')
                <p class="text-[11px] text-rose-600 font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-[#0A0E2E] mb-1.5">
                Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <div class="relative" x-data="{ show: false }">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#6C7E75]">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full pl-10 pr-10 py-2.5 bg-[#F4F6F5] border border-transparent focus:border-[#ffa916] focus:bg-white rounded-xl text-xs sm:text-sm font-medium text-[#0A0E2E] placeholder-[#6C7E75] transition-all outline-hidden {{ $errors->has('password') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6C7E75] hover:text-[#0A0E2E] cursor-pointer">
                    <x-heroicon-o-eye x-show="!show" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="show" class="w-4 h-4" x-cloak />
                </button>
            </div>
            @error('password')
                <p class="text-[11px] text-rose-600 font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between gap-2 pt-1">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-[#DEE2E7] text-[#ffa916] focus:ring-[#ffa916]/20 accent-[#ffa916] cursor-pointer">
                <label for="remember_me" class="ms-2 text-xs text-[#6C7E75] font-medium cursor-pointer select-none hover:text-[#0A0E2E]">
                    Ingat saya di perangkat ini
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-[#120F8B] hover:text-[#ffa916] hover:underline font-semibold transition-colors shrink-0">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="w-full bg-[#ffa916] hover:bg-[#ffb738] text-[#0A0E2E] font-bold py-2.5 px-4 rounded-xl text-xs sm:text-sm transition-all shadow-[0_4px_12px_rgba(255,169,22,0.25)] hover:shadow-[0_6px_16px_rgba(255,169,22,0.35)] active:scale-98 flex items-center justify-center gap-2 cursor-pointer">
                <span>Masuk ke Akun</span>
                <x-heroicon-o-arrow-right class="w-4 h-4 stroke-2" />
            </button>
        </div>

        <!-- Register Link -->
        <div class="pt-4 border-t border-[#E9EFEF] text-center text-xs text-[#6C7E75]">
            Belum memiliki akun civitas?
            <a href="{{ route('register') }}" class="text-[#0A0E2E] font-bold hover:text-[#ffa916] underline ms-1 transition-colors">
                Daftar sekarang
            </a>
        </div>
    </form>
</x-guest-layout>
