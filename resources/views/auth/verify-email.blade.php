<x-guest-layout title="Verifikasi Email">
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#181B21] tracking-tight">Verifikasi Alamat Email</h1>
        <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1.5 leading-relaxed">
            Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik tautan verifikasi yang telah kami kirimkan ke email Anda.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl font-medium text-xs sm:text-sm text-emerald-800 flex items-start gap-2.5 shadow-sm">
            <x-heroicon-o-check-circle class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
            <span class="leading-relaxed">Tautan verifikasi baru telah berhasil dikirimkan ke alamat email yang Anda daftarkan. Silakan periksa kotak masuk atau folder spam Anda.</span>
        </div>
    @endif

    <div class="space-y-3 pt-1">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-ui.button type="submit" variant="primary" class="w-full">
                <span>Kirim Ulang Email Verifikasi</span>
                <x-heroicon-o-arrow-path class="w-4 h-4 stroke-2" />
            </x-ui.button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center pt-3 border-t border-[#DEE2E7]">
            @csrf

            <button type="submit"
                class="min-h-[40px] px-4 rounded-xl text-xs font-semibold text-[#495465] hover:text-[#EF4444] hover:bg-red-50 transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                <x-heroicon-o-arrow-left-on-rectangle class="w-4 h-4" />
                <span>Keluar dari Akun (Log Out)</span>
            </button>
        </form>
    </div>
</x-guest-layout>
