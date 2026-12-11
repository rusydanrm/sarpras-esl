<x-guest-layout title="Lupa Kata Sandi">
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Lupa Kata Sandi?</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1 leading-relaxed">
            Masukkan alamat email resmi Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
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

        <!-- Submit Button -->
        <div class="pt-2">
            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Kirim Tautan Reset Sandi</span>
                <x-heroicon-o-paper-airplane class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </div>

        <!-- Back to Login Link -->
        <div class="pt-4 border-t border-[#DEE2E7] text-center text-xs text-[#495465]">
            Ingat kata sandi akun Anda?
            <a href="{{ route('login') }}" class="text-[#120F8B] font-bold hover:underline ms-1 transition-colors rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                Kembali ke halaman masuk
            </a>
        </div>
    </form>
</x-guest-layout>
