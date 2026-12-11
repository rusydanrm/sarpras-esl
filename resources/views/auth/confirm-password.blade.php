<x-guest-layout title="Konfirmasi Kata Sandi">
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Konfirmasi Keamanan</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1 leading-relaxed">
            Ini adalah area aman aplikasi. Masukkan kata sandi akun Anda untuk mengonfirmasi akses sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Kata Sandi Akun <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" autofocus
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

        <!-- Submit Button -->
        <div class="pt-2">
            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Konfirmasi & Lanjutkan</span>
                <x-heroicon-o-arrow-right class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </div>

        <!-- Back to Dashboard -->
        <div class="pt-3 border-t border-[#DEE2E7] text-center">
            <a href="{{ route('dashboard') }}"
                class="min-h-[40px] px-4 rounded-xl text-xs font-semibold text-[#120F8B] hover:bg-[#120F8B]/5 transition-colors inline-flex items-center justify-center gap-1.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </form>
</x-guest-layout>
