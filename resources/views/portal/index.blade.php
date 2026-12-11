<x-layouts.public title="Katalog Ruangan & Fasilitas">
    <div x-data="{
        gedungAktif: '{{ request('gedung_id') ?? '' }}',

        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('portal.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('gridWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },

        pilihGedung(id) {
            this.gedungAktif = id;
            document.getElementById('inputGedung').value = id;
            this.terapkanFilter();
        },

        handleGridClick(e) {
            const link = e.target.closest('#gridWrapper a.page-link, #gridWrapper nav a');
            if (link && link.href) {
                e.preventDefault();
                fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('gridWrapper').innerHTML = html;
                        window.history.replaceState({}, '', link.href);
                    });
            }
        }
    }" @click="handleGridClick($event)">

        <!-- Hero Banner -->
        <div class="bg-[#0A0E2E] rounded-2xl p-6 sm:p-8 lg:p-10 text-white relative overflow-hidden shadow-md mb-6">
            <div class="relative z-10">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-5 text-white">
                    Data Fasilitas, Inventaris &amp; Ruangan
                </h1>

                <!-- Quick Stats Pills -->
                <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-stretch sm:items-center gap-3 pt-1 tabular-nums">
                    <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#ffa916] text-[#0A0E2E] flex items-center justify-center font-bold text-xs shrink-0">
                            <x-heroicon-o-home-modern class="w-4 h-4 stroke-2" />
                        </div>
                        <div>
                            <div class="text-xs text-slate-300 font-semibold">Ruangan</div>
                            <div class="text-sm font-extrabold text-white">{{ $totalRuangan ?? 0 }} Ruang</div>
                        </div>
                    </div>

                    <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-400 text-[#0A0E2E] flex items-center justify-center font-bold text-xs shrink-0">
                            <x-heroicon-o-cube class="w-4 h-4 stroke-2" />
                        </div>
                        <div>
                            <div class="text-xs text-slate-300 font-semibold">Total Unit</div>
                            <div class="text-sm font-extrabold text-white">{{ number_format($totalBarang ?? 0) }} Unit</div>
                        </div>
                    </div>

                    <div class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-400 text-[#0A0E2E] flex items-center justify-center font-bold text-xs shrink-0">
                            <x-heroicon-o-banknotes class="w-4 h-4 stroke-2" />
                        </div>
                        <div>
                            <div class="text-xs text-slate-300 font-semibold">Nilai Aset Terdata</div>
                            <div class="text-sm font-extrabold text-white">Rp {{ number_format($totalNilaiSeluruh ?? 0, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Section -->
        <div class="mb-6 space-y-3">
            <!-- Hidden Filter Form for AJAX sync -->
            <form id="filterForm" method="GET" @submit.prevent class="hidden">
                <input type="hidden" name="gedung_id" id="inputGedung" :value="gedungAktif">
            </form>

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <!-- Gedung Tabs -->
                <div class="overflow-x-auto pb-1 -mx-1 px-1 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden select-none">
                    <div class="flex items-center gap-2 min-w-max p-0.5">
                        <button type="button"
                            @click="pilihGedung('')"
                            :aria-pressed="(gedungAktif === '').toString()"
                            :class="gedungAktif === '' 
                                ? 'bg-[#0A0E2E] text-white shadow-sm font-semibold' 
                                : 'bg-white border border-[#DEE2E7] text-[#495465] hover:bg-[#F7F8F9] hover:text-[#181B21] font-medium'"
                            class="px-4 py-2 min-h-[40px] rounded-xl text-xs transition-colors flex items-center gap-2 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                            <span>Semua Gedung</span>
                            <span :class="gedungAktif === '' ? 'bg-[#ffa916] text-[#0A0E2E] font-bold' : 'bg-[#F7F8F9] text-[#495465] font-semibold'"
                                class="text-xs px-2 py-0.5 rounded-full transition-colors tabular-nums">
                                {{ $totalRuangan ?? 0 }}
                            </span>
                        </button>

                        @foreach ($gedungList as $g)
                            <button type="button"
                                @click="pilihGedung('{{ $g->gedung_id }}')"
                                :aria-pressed="(gedungAktif == '{{ $g->gedung_id }}').toString()"
                                :class="gedungAktif == '{{ $g->gedung_id }}' 
                                    ? 'bg-[#0A0E2E] text-white shadow-sm font-semibold' 
                                    : 'bg-white border border-[#DEE2E7] text-[#495465] hover:bg-[#F7F8F9] hover:text-[#181B21] font-medium'"
                                class="px-4 py-2 min-h-[40px] rounded-xl text-xs transition-colors flex items-center gap-2 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                                <span>{{ $g->nama_gedung }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Search Input -->
                <div class="relative w-full lg:w-80 shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="search" form="filterForm" name="cari" value="{{ request('cari') }}"
                        placeholder="Cari nama atau kode ruangan…"
                        aria-label="Cari nama atau kode ruangan"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>
            </div>
        </div>

        <!-- Ruangan Cards Grid Container -->
        <div id="gridWrapper" aria-live="polite">
            @include('portal._grid', ['ruanganList' => $ruanganList])
        </div>

    </div>
</x-layouts.public>