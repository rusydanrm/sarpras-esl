<x-guest-layout title="Reset Kata Sandi">
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Atur Ulang Kata Sandi</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1 leading-relaxed">
            Buat kata sandi baru yang kuat dan aman untuk akun Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Alamat Email <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                </div>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                    class="w-full pl-10 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('email') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
            </div>
            @error('email')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- New Password -->
        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Kata Sandi Baru <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-key class="w-4 h-4" />
                </div>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required minlength="8" autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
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

        <!-- Confirm Password -->
        <div x-data="{ showConfirm: false }">
            <label for="password_confirmation" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Konfirmasi Kata Sandi Baru <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-shield-check class="w-4 h-4" />
                </div>
                <input id="password_confirmation" :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required minlength="8" autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                    class="w-full pl-10 pr-12 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('password_confirmation') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
                <button type="button" @click="showConfirm = !showConfirm"
                    :aria-label="showConfirm ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 my-auto w-11 h-11 flex items-center justify-center text-[#495465] hover:text-[#181B21] rounded-r-xl transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <x-heroicon-o-eye x-show="!showConfirm" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="showConfirm" class="w-4 h-4" x-cloak />
                </button>
            </div>
            @error('password_confirmation')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Simpan Kata Sandi Baru</span>
                <x-heroicon-o-check class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </div>

        <!-- Back to Login Link -->
        <div class="pt-4 border-t border-[#DEE2E7] text-center text-xs text-[#495465]">
            Sudah ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-[#120F8B] font-bold hover:underline ms-1 transition-colors rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                Kembali ke halaman masuk
            </a>
        </div>
    </form>
</x-guest-layout>
