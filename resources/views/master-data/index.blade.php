@php
    $modalTarget = old('_modal');
    $pkName = $konfig['model']::make()->getKeyName();
    $kolomUtama = $konfig['kolom'];
    $oldEditMaster = ($errors->any() && $modalTarget === 'edit') ? [
        $pkName => old('_edit_id'),
        $kolomUtama => old($kolomUtama),
        'kontak' => old('kontak'),
        'masa_pakai_tahun' => old('masa_pakai_tahun', 5),
    ] : null;
    $oldTambahMaster = ($errors->any() && $modalTarget === 'tambah') ? [
        $kolomUtama => old($kolomUtama),
        'kontak' => old('kontak'),
        'masa_pakai_tahun' => old('masa_pakai_tahun', 5),
    ] : [];
@endphp
<x-layouts.app title="Master Data">
    <div x-data="{
        modalOpen: {{ $errors->any() && in_array($modalTarget, ['tambah', 'edit']) ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($oldEditMaster) }},
        fallback: {{ Illuminate\Support\Js::from($oldTambahMaster) }},
        tabAktif: '{{ $tab }}',
        editMaster(item) {
            this.editData = item;
            this.modalOpen = true;
        },
        tambahMaster() {
            this.editData = null;
            this.fallback = {};
            this.modalOpen = true;
        },
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('master-data.index') }}?tab={{ $tab }}&' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            const inputQ = document.getElementById('inputCari');
            if (inputQ) inputQ.value = '';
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
                    <h1 class="text-2xl font-bold tracking-tight text-[#0A0E2E]">Master Data Referensi</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <x-ui.button type="button" variant="primary" size="md" @click="tambahMaster()">
                    <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                    <span>Tambah {{ $konfig['label'] }}</span>
                </x-ui.button>
            </div>
        </div>

        <!-- Success & Error Alerts -->
        @if (session('success'))
            <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200/80 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">{{ session('success') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-5 p-4 bg-rose-50 border border-rose-200/80 rounded-2xl flex items-start gap-3 text-sm text-rose-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0 mt-0.5">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <h4 class="font-bold mb-1">Terdapat beberapa kesalahan:</h4>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Bento Metric Cards Master Data -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            @foreach ($daftarTab as $key => $meta)
                @php
                    $isAktif = ($tab === $key);
                @endphp
                <a href="{{ route('master-data.index', ['tab' => $key]) }}"
                    @if ($isAktif) aria-current="page" @endif
                    class="rounded-2xl border p-4 sm:p-5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/40 transition-colors duration-200 block group shadow-[0_2px_12px_rgba(10,14,46,0.03)]
                        {{ $isAktif 
                            ? 'bg-white border-[#ffa916] ring-2 ring-[#ffa916]/30 shadow-sm' 
                            : 'bg-white border-[#DEE2E7] hover:border-slate-300' }}">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold {{ $isAktif ? 'text-[#0A0E2E]' : 'text-[#495465]' }}">
                            {{ $meta['label'] }}
                        </span>
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center transition-colors
                            {{ $isAktif ? 'bg-[#0A0E2E] text-[#ffa916]' : 'bg-[#0A0E2E]/5 text-[#0A0E2E] group-hover:bg-[#0A0E2E]/10' }}">
                            <x-dynamic-component :component="'heroicon-o-' . ($meta['icon'] ?? 'circle-stack')" class="w-4 h-4" />
                        </span>
                    </div>
                    <div class="text-2xl font-extrabold text-[#181B21] tracking-tight tabular-nums">
                        {{ $tabCounts[$key] ?? 0 }}
                        <span class="text-xs font-semibold text-[#495465]">Data</span>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#DEE2E7] shadow-sm mb-5">
            <form id="filterForm" method="GET" @submit.prevent class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <!-- Search Input Box -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="text" id="inputCari" name="q" value="{{ request('q') }}"
                        placeholder="Cari {{ strtolower($konfig['label']) }}..."
                        aria-label="Cari {{ strtolower($konfig['label']) }}"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-9 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>

                <!-- Tombol Reset -->
                <div class="flex items-center gap-2">
                    <x-ui.button type="button" variant="outline" size="sm" class="min-h-[42px]" @click="resetFilter()">
                        <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                        <span>Reset</span>
                    </x-ui.button>
                </div>
            </form>
        </div>

        <!-- Tabel Data AJAX Wrapper -->
        <div id="tabelWrapper" aria-live="polite">
            @include('master-data._table', ['tab' => $tab, 'data' => $data, 'konfig' => $konfig])
        </div>

        <!-- Modal Tambah / Edit Master Data -->
        <x-ui.modal open="modalOpen"
            titleExpr="editData ? 'Edit {{ $konfig['label'] }}' : 'Tambah {{ $konfig['label'] }} Baru'"
            maxWidth="md">
            <form method="POST"
                :action="editData ? `/master-data/{{ $tab }}/${editData.{{ $konfig['model']::make()->getKeyName() }}}` : '/master-data/{{ $tab }}'">
                @csrf
                <input type="hidden" name="_modal" :value="editData ? 'edit' : 'tambah'">
                <input type="hidden" name="_edit_id" :value="editData?.{{ $konfig['model']::make()->getKeyName() }} ?? ''">
                <template x-if="editData"><input type="hidden" name="_method" value="PUT"></template>

                <div class="space-y-4">
                    <div>
                        <x-ui.input label="Nama {{ $konfig['label'] }}" name="{{ $konfig['kolom'] }}"
                            x-bind:value="editData ? (editData['{{ $konfig['kolom'] }}'] ?? '') : (fallback['{{ $konfig['kolom'] }}'] ?? '')"
                            placeholder="Masukkan nama {{ strtolower($konfig['label']) }}..." required />
                    </div>

                    @if ($tab === 'jenis-barang')
                        <div>
                            <x-ui.input type="number" label="Masa Pakai Standar (Tahun)" name="masa_pakai_tahun"
                                x-bind:value="editData ? (editData.masa_pakai_tahun ?? 5) : (fallback.masa_pakai_tahun ?? 5)" min="1" max="50"
                                placeholder="Contoh: 5" required />
                            <p class="text-xs text-[#495465] mt-1">Digunakan sebagai masa manfaat default untuk perhitungan penyusutan & rekomendasi peremajaan aset.</p>
                        </div>
                    @elseif ($tab === 'vendor')
                        <div>
                            <x-ui.input label="Kontak / Narahubung" name="kontak"
                                x-bind:value="editData ? (editData.kontak ?? '') : (fallback.kontak ?? '')"
                                placeholder="Contoh: 0812-xxxx / email@vendor.co.id" />
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 mt-5 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Data</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

    </div>
</x-layouts.app>
