@php
    $isNonaktif = auth()->check() && auth()->user()->status === 'nonaktif';
@endphp
<x-guest-layout :title="$isNonaktif ? 'Akun Dinonaktifkan' : 'Menunggu Persetujuan'">
    <div class="text-center" x-data>
        @if ($isNonaktif)
            <div class="w-16 h-16 rounded-2xl bg-red-50 border border-red-200 flex items-center justify-center text-red-700 mx-auto mb-4 shadow-sm">
                <x-heroicon-o-no-symbol class="w-8 h-8" />
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-800 border border-red-200 mb-2.5">
                <span class="w-2 h-2 rounded-full bg-[#EF4444]"></span>
                <span>Status: Akun Nonaktif</span>
            </span>

            <h1 class="text-xl font-extrabold text-[#181B21] tracking-tight">Akses Akun Dinonaktifkan</h1>
            <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1.5 leading-relaxed max-w-sm mx-auto">
                Akun Anda saat ini berstatus <strong>Nonaktif</strong> oleh Administrator Sarpras ESL sehingga belum dapat mengakses sistem. Silakan hubungi tim Admin Departemen ESL apabila Anda memerlukan pengaktifan kembali.
            </p>
        @else
            <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 mx-auto mb-4 relative shadow-sm">
                <x-heroicon-o-clock class="w-8 h-8 text-amber-700" />
            </div>

            <!-- Status Badge -->
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 mb-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                <span>Status: Menunggu Persetujuan</span>
            </span>

            <h1 class="text-xl font-extrabold text-[#181B21] tracking-tight">Akun Sedang Diverifikasi</h1>
            <p class="text-xs sm:text-sm text-[#495465] font-medium mt-1.5 leading-relaxed max-w-sm mx-auto">
                Pendaftaran akun Anda telah tercatat di sistem. Administrator Departemen ESL sedang meninjau data Anda untuk penugasan peran dan pengaktifan hak akses operasional.
            </p>
        @endif

        <!-- Informasi Akun Terdaftar -->
        @auth
            <div class="mt-4 p-3.5 bg-[#F7F8F9] rounded-xl border border-[#DEE2E7] flex items-center justify-between text-xs text-left">
                <div class="min-w-0 pr-2">
                    <div class="font-bold text-[#181B21] truncate">{{ auth()->user()->nama }}</div>
                    <div class="text-xs text-[#495465] truncate mt-0.5">{{ auth()->user()->email }}</div>
                </div>
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full shrink-0 {{ $isNonaktif ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900' }}">
                    {{ $isNonaktif ? 'Nonaktif' : 'Pending' }}
                </span>
            </div>
        @endauth

        @unless ($isNonaktif)
            <!-- Alur Verifikasi -->
            <div class="bg-[#F7F8F9] p-4 rounded-2xl border border-[#DEE2E7] my-5 text-left space-y-3.5">
                <div class="text-xs font-bold uppercase tracking-wider text-[#495465]">Tahapan Aktivasi Akun</div>

                <div class="flex items-start gap-2.5">
                    <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                        <x-heroicon-o-check class="w-3.5 h-3.5 stroke-2" />
                    </div>
                    <div class="text-xs">
                        <div class="font-bold text-[#181B21]">Pendaftaran Berhasil</div>
                        <div class="text-xs text-[#495465] mt-0.5">Formulir pendaftaran akun civitas telah diterima.</div>
                    </div>
                </div>

                <div class="flex items-start gap-2.5">
                    <div class="w-5 h-5 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                    </div>
                    <div class="text-xs">
                        <div class="font-bold text-[#181B21]">Peninjauan Administrator</div>
                        <div class="text-xs text-[#495465] mt-0.5">Admin memverifikasi identitas dan menetapkan peran akses.</div>
                    </div>
                </div>

                <div class="flex items-start gap-2.5">
                    <div class="w-5 h-5 rounded-full bg-slate-200 text-[#495465] flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold tabular-nums">
                        3
                    </div>
                    <div class="text-xs">
                        <div class="font-semibold text-[#495465]">Akses Penuh Diaktifkan</div>
                        <div class="text-xs text-[#495465] mt-0.5">Anda dapat langsung masuk ke dashboard sarpras.</div>
                    </div>
                </div>
            </div>

            <p class="text-xs text-[#495465] mb-5 leading-relaxed">
                Jika proses verifikasi memakan waktu lebih lama dari biasanya, silakan hubungi tim Admin Sarpras ESL secara langsung.
            </p>
        @else
            <div class="my-5"></div>
        @endunless

        <!-- Tombol Aksi -->
        <div class="space-y-2.5">
            <x-ui.button type="button" variant="primary" class="w-full" @click="window.location.reload()">
                <x-heroicon-o-arrow-path class="w-4 h-4" />
                <span>Periksa Status Ulang</span>
            </x-ui.button>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full min-h-[40px] py-2 px-4 rounded-xl text-xs sm:text-sm font-semibold text-[#495465] hover:text-[#EF4444] hover:bg-red-50 border border-transparent hover:border-red-200 transition-colors flex items-center justify-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                    <x-heroicon-o-arrow-right-on-rectangle class="w-4 h-4" />
                    <span>Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>