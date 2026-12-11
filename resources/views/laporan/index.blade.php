<x-layouts.app title="Laporan & Rekap">
    <div x-data="{
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('laporan.index') }}?' + params;

            const btnExcel = document.getElementById('btnEksporExcel');
            if (btnExcel) btnExcel.href = '{{ route('laporan.excel') }}?' + params;

            const btnPdf = document.getElementById('btnEksporPdf');
            if (btnPdf) btnPdf.href = '{{ route('laporan.pdf') }}?' + params;

            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectGedung').value = '';
            document.getElementById('selectKondisi').value = '';
            document.getElementById('selectTahun').value = '';
            document.getElementById('inputSumberDana').value = '';
            this.terapkanFilter();
        },
        handleTableClick(e) {
            const link = e.target.closest('#tabelWrapper a.page-link, #tabelWrapper nav a');
            if (link && link.href) {
                e.preventDefault();
                fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('tabelWrapper').innerHTML = html;
                        window.history.replaceState({}, '', link.href);
                    });
            }
        }
    }" @click="handleTableClick($event)">

        <!-- Page Header ala Spark Admin -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="text-2xl font-bold tracking-tight text-[#0A0E2E]">Laporan & Rekapitulasi</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <x-ui.button id="btnEksporExcel" href="{{ route('laporan.excel', $filter) }}" variant="excel" size="sm">
                    <x-heroicon-o-table-cells class="w-4 h-4 stroke-2" />
                    <span>Ekspor Excel</span>
                </x-ui.button>
                <x-ui.button id="btnEksporPdf" href="{{ route('laporan.pdf', $filter) }}" variant="pdf" size="sm">
                    <x-heroicon-o-document-arrow-down class="w-4 h-4 stroke-2" />
                    <span>Ekspor PDF</span>
                </x-ui.button>
            </div>
        </div>

        <!-- 4 Bento Metric Cards ala Spark Admin -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Card 1: Valuasi Total Aset -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Valuasi Total Aset</span>
                    <span class="w-8 h-8 rounded-xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                        <x-heroicon-o-banknotes class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#0A0E2E] tracking-tight tabular-nums">
                        Rp {{ number_format($totalNilaiPerolehan, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-[#495465] font-medium mt-1 tabular-nums">
                        Nilai Buku: <span class="text-emerald-700 font-bold">Rp {{ number_format($totalNilaiBuku ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Fisik Unit -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Fisik Unit</span>
                    <span class="w-8 h-8 rounded-xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                        <x-heroicon-o-archive-box class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-[#0A0E2E] tracking-tight tabular-nums">
                        {{ number_format($totalUnit, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Kondisi Baik -->
            @php
                $rasioBaik = $totalUnit > 0 ? round(($totalBaik / $totalUnit) * 100, 1) : 0;
            @endphp
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Kondisi Siap Pakai</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700">
                        <x-heroicon-o-check-circle class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-emerald-700 tracking-tight tabular-nums">
                        {{ number_format($totalBaik, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                    </div>
                    <div class="inline-flex items-center gap-1.5 mt-1.5 text-xs font-bold text-emerald-700 tabular-nums">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ $rasioBaik }}% dalam kondisi prima</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Perlu Penanganan (Rusak Ringan & Berat) -->
            @php
                $rasioRusak = $totalUnit > 0 ? round(($totalRusak / $totalUnit) * 100, 1) : 0;
            @endphp
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Perlu Penanganan</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700">
                        <x-heroicon-o-wrench-screwdriver class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-amber-700 tracking-tight tabular-nums">
                        {{ number_format($totalRusak, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                    </div>
                    <div class="inline-flex items-center gap-1.5 mt-1.5 text-xs font-bold text-amber-700 tabular-nums">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>{{ $rasioRusak }}% rusak ringan / berat</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#DEE2E7] shadow-sm mb-5">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:flex xl:flex-wrap xl:items-center gap-3">
                <!-- Search Box -->
                <div class="relative sm:col-span-2 lg:col-span-3 xl:flex-1 xl:min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="text" id="inputCari" name="q" value="{{ $filter['q'] ?? '' }}"
                        placeholder="Cari nama barang, kode aset, merek..."
                        aria-label="Cari nama barang, kode aset, atau merek"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-9 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>

                <!-- Filter Gedung -->
                <div class="xl:w-44">
                    <select id="selectGedung" name="gedung_id" aria-label="Filter berdasarkan gedung" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Gedung</option>
                        @foreach ($gedungList as $g)
                            <option value="{{ $g->gedung_id }}" @selected(($filter['gedung_id'] ?? '') == $g->gedung_id)>
                                {{ $g->nama_gedung }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kondisi -->
                <div class="xl:w-40">
                    <select id="selectKondisi" name="kondisi" aria-label="Filter berdasarkan kondisi" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Kondisi</option>
                        @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                            <option value="{{ $k }}" @selected(($filter['kondisi'] ?? '') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Tahun Perolehan -->
                <div class="xl:w-36">
                    <select id="selectTahun" name="tahun" aria-label="Filter berdasarkan tahun perolehan" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Tahun</option>
                        @foreach ($tahunList as $thn)
                            <option value="{{ $thn }}" @selected(($filter['tahun'] ?? '') == $thn)>{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Sumber Dana -->
                <div class="xl:w-44">
                    <input type="text" id="inputSumberDana" name="sumber_dana" value="{{ $filter['sumber_dana'] ?? '' }}"
                        placeholder="Sumber dana..."
                        aria-label="Filter berdasarkan sumber dana"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>

                <!-- Tombol Reset -->
                <x-ui.button type="button" variant="outline" size="sm" class="min-h-[42px]" @click="resetFilter()">
                    <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </x-ui.button>
            </form>
        </div>

        <!-- Tabel Data AJAX Wrapper -->
        <div id="tabelWrapper" aria-live="polite">
            @include('laporan._table', ['preview' => $preview])
        </div>

    </div>
</x-layouts.app>