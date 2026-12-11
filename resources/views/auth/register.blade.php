<x-guest-layout title="Daftar Akun">
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Pendaftaran Akun Baru</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1">Daftarkan akun staf/civitas untuk mengakses layanan sarpras ESL</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="nama" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Nama Lengkap & Gelar <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-user class="w-4 h-4" />
                </div>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus autocomplete="name"
                    placeholder="Contoh: Dr. Budi Santoso, M.Si"
                    class="w-full pl-10 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('nama') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
            </div>
            @error('nama')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Alamat Email IPB / Instansi <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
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

        <!-- Kata Sandi -->
        <div x-data="{ showPass: false }">
            <label for="password" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Kata Sandi (Minimal 8 Karakter) <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <input id="password" :type="showPass ? 'text' : 'password'" name="password" required minlength="8" autocomplete="new-password"
                    placeholder="Minimal 8 karakter..."
                    class="w-full pl-10 pr-12 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors {{ $errors->has('password') ? '!border-[#EF4444] !bg-red-50/30' : '' }}">
                <button type="button" @click="showPass = !showPass"
                    :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 my-auto w-11 h-11 flex items-center justify-center text-[#495465] hover:text-[#181B21] rounded-r-xl transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <x-heroicon-o-eye x-show="!showPass" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="showPass" class="w-4 h-4" x-cloak />
                </button>
            </div>
            @error('password')
                <p class="text-xs text-[#EF4444] font-medium mt-1.5 flex items-center gap-1">
                    <x-heroicon-o-exclamation-circle class="w-4 h-4 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Konfirmasi Kata Sandi -->
        <div x-data="{ showConfirm: false }">
            <label for="password_confirmation" class="block text-xs font-semibold text-[#181B21] mb-1.5">
                Konfirmasi Kata Sandi <span class="text-[#EF4444] font-bold">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <input id="password_confirmation" :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required minlength="8" autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru..."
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

        <!-- Info Card: Status Pending -->
        <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 flex items-start gap-3">
            <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                <x-heroicon-o-shield-check class="w-4 h-4" />
            </div>
            <div class="text-xs leading-relaxed">
                Akun yang didaftarkan akan berstatus <strong>Pending</strong> terlebih dahulu untuk diverifikasi dan ditentukan peran aksesnya oleh Administrator Sarpras.
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-1">
            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Daftarkan Akun Civitas</span>
                <x-heroicon-o-arrow-right class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </div>

        <!-- Login Link -->
        <div class="pt-4 border-t border-[#DEE2E7] text-center text-xs text-[#495465]">
            Sudah memiliki akun terdaftar?
            <a href="{{ route('login') }}" class="text-[#120F8B] font-bold hover:underline ms-1 transition-colors rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>
