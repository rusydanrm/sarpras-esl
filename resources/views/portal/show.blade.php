<x-layouts.public title="{{ $ruangan->nama_ruang }}">
    <div x-data="{
        kondisiAktif: '{{ request('kondisi') ?? '' }}',

        async terapkanFilter() {
            const form = document.getElementById('filterBarang');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('portal.show', $ruangan) }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelBarangWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },

        pilihKondisi(k) {
            this.kondisiAktif = k;
            document.getElementById('inputKondisi').value = k;
            this.terapkanFilter();
        },

        handleTableClick(e) {
            const link = e.target.closest('#tabelBarangWrapper a.page-link, #tabelBarangWrapper nav a');
            if (link && link.href) {
                e.preventDefault();
                fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('tabelBarangWrapper').innerHTML = html;
                        window.history.replaceState({}, '', link.href);
                    });
            }
        }
    }" @click="handleTableClick($event)">

        <!-- Breadcrumb Kembali -->
        <div class="mb-5">
            <x-ui.button href="{{ route('portal.index') }}" variant="outline" size="sm">
                <x-heroicon-o-arrow-left class="w-3.5 h-3.5" />
                <span>Kembali ke Katalog Ruangan</span>
            </x-ui.button>
        </div>

        <!-- Hero Room Info Card (Flattened, Clean Dividers) -->
        <div class="bg-white border border-[#DEE2E7] rounded-2xl p-5 sm:p-7 mb-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 pb-5 border-b border-[#DEE2E7]">
                <div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#495465] mb-1.5">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#120F8B]"></span>
                        <span>{{ $ruangan->gedung->nama_gedung }}</span>
                        <span>&bull;</span>
                        <span>Lantai {{ $ruangan->lantai ?? 1 }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#181B21] tracking-tight">
                            {{ $ruangan->nama_ruang }}
                        </h1>
                        @if ($ruangan->kode_ruang)
                            <span class="px-2.5 py-1 bg-[#0A0E2E] text-[#ffa916] font-mono text-xs font-bold rounded-lg">
                                {{ $ruangan->kode_ruang }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Ringkasan Aset Ruangan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 lg:border-l lg:border-[#DEE2E7] lg:pl-6 tabular-nums">
                    <div>
                        <div class="text-xs text-[#495465] font-semibold">Item Inventaris</div>
                        <div class="text-lg font-extrabold text-[#181B21] mt-0.5">{{ number_format($totalItem) }} unit</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#495465] font-semibold">Total Nilai Aset</div>
                        <div class="text-lg font-extrabold text-[#181B21] mt-0.5">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Dimensi Fisik Ruangan (Responsive 1 col mobile -> 3 cols sm+) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:divide-x sm:divide-[#DEE2E7] pt-5 text-xs tabular-nums">
                <div>
                    <div class="text-[#495465] font-medium mb-0.5">Panjang Ruangan</div>
                    <div class="text-base font-bold text-[#181B21]">{{ $ruangan->panjang_m !== null ? $ruangan->panjang_m . ' meter' : '-' }}</div>
                </div>
                <div class="sm:pl-4">
                    <div class="text-[#495465] font-medium mb-0.5">Lebar Ruangan</div>
                    <div class="text-base font-bold text-[#181B21]">{{ $ruangan->lebar_m !== null ? $ruangan->lebar_m . ' meter' : '-' }}</div>
                </div>
                <div class="sm:pl-4">
                    <div class="text-[#495465] font-medium mb-0.5">Luas Total</div>
                    <div class="text-base font-bold text-[#181B21]">{{ $ruangan->luas_m2 !== null ? number_format($ruangan->luas_m2, 2) . ' m²' : '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Section Daftar Barang Inventaris -->
        <div class="space-y-4">
            <!-- Header Controls: Title & Condition Filter -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#181B21] flex items-center gap-2">
                        <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-[#120F8B]" />
                        <span>Daftar Inventaris Barang</span>
                    </h2>
                </div>

                <!-- Condition Filter Pills (Wraps cleanly on mobile, AA contrast) -->
                <form id="filterBarang" method="GET" @submit.prevent class="flex flex-wrap items-center gap-2">
                    <input type="hidden" name="kondisi" id="inputKondisi" :value="kondisiAktif">

                    <button type="button" @click="pilihKondisi('')"
                        :aria-pressed="(kondisiAktif === '').toString()"
                        :class="kondisiAktif === '' 
                            ? 'bg-[#0A0E2E] text-white shadow-sm font-semibold' 
                            : 'bg-white border border-[#DEE2E7] text-[#495465] hover:bg-[#F7F8F9] hover:text-[#181B21] font-medium'"
                        class="px-3.5 py-2 min-h-[38px] rounded-xl text-xs transition-colors cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                        Semua Kondisi
                    </button>

                    <button type="button" @click="pilihKondisi('Baik')"
                        :aria-pressed="(kondisiAktif === 'Baik').toString()"
                        :class="kondisiAktif === 'Baik' 
                            ? 'bg-emerald-700 text-white shadow-sm font-semibold' 
                            : 'bg-white border border-[#DEE2E7] text-emerald-800 hover:bg-emerald-50 font-medium'"
                        class="px-3.5 py-2 min-h-[38px] rounded-xl text-xs transition-colors cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/30">
                        Kondisi Baik
                    </button>

                    <button type="button" @click="pilihKondisi('Rusak Ringan')"
                        :aria-pressed="(kondisiAktif === 'Rusak Ringan').toString()"
                        :class="kondisiAktif === 'Rusak Ringan' 
                            ? 'bg-amber-100 text-amber-900 border border-amber-400 shadow-sm font-bold' 
                            : 'bg-white border border-[#DEE2E7] text-amber-800 hover:bg-amber-50 font-medium'"
                        class="px-3.5 py-2 min-h-[38px] rounded-xl text-xs transition-colors cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/30">
                        Rusak Ringan
                    </button>

                    <button type="button" @click="pilihKondisi('Rusak Berat')"
                        :aria-pressed="(kondisiAktif === 'Rusak Berat').toString()"
                        :class="kondisiAktif === 'Rusak Berat' 
                            ? 'bg-red-700 text-white shadow-sm font-semibold' 
                            : 'bg-white border border-[#DEE2E7] text-red-800 hover:bg-red-50 font-medium'"
                        class="px-3.5 py-2 min-h-[38px] rounded-xl text-xs transition-colors cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600/30">
                        Rusak Berat
                    </button>
                </form>
            </div>

            <!-- Tabel Barang Wrapper -->
            <div id="tabelBarangWrapper" aria-live="polite">
                @include('portal._barang_table', ['barang' => $barang])
            </div>
        </div>

    </div>
</x-layouts.public>