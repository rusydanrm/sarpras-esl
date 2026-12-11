<x-layouts.app title="Impor Berhasil">
    <div class="max-w-xl mx-auto py-12">
        <div class="bg-white border border-[#DEE2E7] rounded-2xl p-8 sm:p-10 text-center shadow-sm">
            <!-- Success Icon Badge -->
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto mb-5">
                <x-heroicon-o-check-badge class="w-9 h-9" />
            </div>

            <!-- Title & Description -->
            <h1 class="text-2xl font-bold tracking-tight text-[#181B21] mb-2">Impor Data Berhasil Disimpan!</h1>
            <p class="text-sm text-[#495465] max-w-md mx-auto leading-relaxed">
                Seluruh data barang inventaris telah berhasil divalidasi dan dicatat ke dalam basis data Departemen ESL IPB University.
            </p>

            <!-- Quantity Counter Pill -->
            <div class="my-6">
                <x-ui.badge variant="success" :dot="true" class="px-4 py-1.5 text-xs font-bold tabular-nums">
                    {{ $jumlah }} Item Barang Baru Terdaftar
                </x-ui.badge>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 pt-1">
                <x-ui.button href="{{ route('barang.index') }}" variant="primary" class="w-full sm:w-auto">
                    <x-heroicon-o-archive-box class="w-4 h-4" />
                    <span>Buka Data Barang</span>
                </x-ui.button>

                <x-ui.button href="{{ route('impor.index') }}" variant="outline" class="w-full sm:w-auto">
                    <x-heroicon-o-arrow-up-tray class="w-4 h-4 text-[#495465]" />
                    <span>Impor Data Lainnya</span>
                </x-ui.button>
            </div>
        </div>
    </div>
</x-layouts.app>