@php
    $modalTarget = old('_modal');
    $oldKoordinatorIds = array_values(array_map('strval', old('koordinator_id', [])));
    $oldRuanganPayload = fn () => [
        'ruangan_id' => old('_edit_id'),
        'gedung_id' => old('gedung_id'),
        'kode_ruang' => old('kode_ruang'),
        'nama_ruang' => old('nama_ruang'),
        'wing' => old('wing'),
        'lantai' => old('lantai', 1),
        'lokasi' => old('lokasi'),
        'panjang_m' => old('panjang_m', 0),
        'lebar_m' => old('lebar_m', 0),
        'koordinator_ids' => $oldKoordinatorIds,
        'keterangan' => old('keterangan'),
    ];
    $oldEditRuangan = ($errors->any() && $modalTarget === 'edit') ? $oldRuanganPayload() : null;
    $oldTambahRuangan = ($errors->any() && $modalTarget === 'tambah') ? $oldRuanganPayload() : [];
    $oldTambahKoordinator = ($errors->any() && $modalTarget === 'tambah') ? $oldKoordinatorIds : [];
    $initialSelectedKoordinator = $oldEditRuangan
        ? ($oldEditRuangan['koordinator_ids'] ?? [])
        : $oldTambahKoordinator;
@endphp
<x-layouts.app title="Inventaris Ruangan">
    <div x-data="{
        modalOpen: {{ $errors->any() && in_array($modalTarget, ['tambah', 'edit']) ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($oldEditRuangan) }},
        fallback: {{ Illuminate\Support\Js::from($oldTambahRuangan) }},
        selectedKoordinator: {{ Illuminate\Support\Js::from($initialSelectedKoordinator) }},
        tambahRuangan() {
            this.editData = null;
            this.fallback = {};
            this.selectedKoordinator = [];
            this.modalOpen = true;
        },
        editRuangan(item) {
            this.editData = item;
            const ids = item?.koordinator_ids ?? (Array.isArray(item?.koordinator) ? item.koordinator.map(k => k.user_id) : []);
            this.selectedKoordinator = ids.map(String);
            this.modalOpen = true;
        },
        toggleKoordinator(id) {
            const strId = String(id);
            if (this.selectedKoordinator.includes(strId)) {
                this.selectedKoordinator = this.selectedKoordinator.filter(v => v !== strId);
            } else {
                this.selectedKoordinator.push(strId);
            }
        },
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('ruangan.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectGedung').value = '';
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
    }">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Inventaris Ruangan</h1>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#181B21] shadow-sm tabular-nums">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Total: <strong class="text-[#181B21] font-bold">{{ $ruangan->total() }}</strong> Ruangan</span>
                </div>
                @if (auth()->user()->role === 'admin')
                    <x-ui.button variant="primary" @click="tambahRuangan()">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Tambah Ruangan</span>
                    </x-ui.button>
                @endif
            </div>
        </div>

        <!-- Success & Error Alerts -->
        @if (session('success'))
            <div role="status" class="mb-5 p-4 bg-emerald-50 border border-emerald-200/80 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">{{ session('success') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-5 p-4 bg-rose-50 border border-rose-200/80 rounded-2xl flex items-start gap-3 text-sm text-rose-800 shadow-sm">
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

        <!-- Filter Toolbar -->
        <div class="bg-white rounded-2xl border border-[#DEE2E7] p-3.5 sm:p-4 mb-5 shadow-sm">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:items-center gap-3">
                <!-- Search Input Box -->
                <div class="relative sm:col-span-2 lg:flex-1">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-[#495465] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="cari" id="inputCari" value="{{ request('cari') }}" 
                        placeholder="Cari nama atau kode ruangan…"
                        aria-label="Cari nama atau kode ruangan"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-4 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium" />
                </div>

                <!-- Dropdown Gedung -->
                <div class="w-full lg:w-56">
                    <select name="gedung_id" id="selectGedung" aria-label="Filter berdasarkan gedung" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer">
                        <option value="">Semua Gedung</option>
                        @foreach ($gedungList as $g)
                            <option value="{{ $g->gedung_id }}" @selected(request('gedung_id') == $g->gedung_id)>{{ $g->nama_gedung }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button" 
                    @click="resetFilter()"
                    aria-label="Reset filter"
                    title="Reset filter"
                    class="w-full lg:w-auto px-3.5 py-2.5 min-h-[42px] text-xs sm:text-sm text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl font-semibold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/25">
                    <x-heroicon-o-arrow-path class="w-4 h-4" />
                    <span>Reset</span>
                </button>
            </form>
        </div>

        <!-- Tabel Container (AJAX Target) -->
        <div id="tabelWrapper" @click="handleTableClick($event)">
            @include('ruangan._table', ['ruangan' => $ruangan])
        </div>

        {{-- Modal Tambah / Edit Ruangan --}}
        <x-ui.modal open="modalOpen" titleExpr="editData ? 'Edit Data Ruangan' : 'Tambah Ruangan Baru'" maxWidth="lg">
            <form method="POST" :action="editData ? `/ruangan/${editData.ruangan_id}` : '/ruangan'">
                @csrf
                <input type="hidden" name="_modal" :value="editData ? 'edit' : 'tambah'">
                <input type="hidden" name="_edit_id" :value="editData?.ruangan_id ?? ''">
                <template x-if="editData"><input type="hidden" name="_method" value="PUT"></template>

                <div class="space-y-4">
                    @if (auth()->user()->role === 'admin')
                        <x-ui.select label="Gedung" name="gedung_id"
                            x-bind:value="editData ? (editData.gedung_id ?? '') : (fallback.gedung_id ?? '')" required>
                            @foreach ($gedungList as $g)
                                <option value="{{ $g->gedung_id }}">
                                    {{ $g->nama_gedung }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    @else
                        <input type="hidden" name="gedung_id" :value="editData?.gedung_id ?? ''">
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Kode Ruang" name="kode_ruang" x-bind:value="editData ? (editData.kode_ruang ?? '') : (fallback.kode_ruang ?? '')" placeholder="Contoh: R-101 / LAB-ESL" />
                        <x-ui.input label="Nama Ruang" name="nama_ruang" x-bind:value="editData ? (editData.nama_ruang ?? '') : (fallback.nama_ruang ?? '')" required placeholder="Contoh: Ruang Sidang Utama" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Wing" name="wing" x-bind:value="editData ? (editData.wing ?? '') : (fallback.wing ?? '')" placeholder="Wing A / Wing B / dll" />
                        <x-ui.input label="Lantai" type="number" name="lantai" x-bind:value="editData ? (editData.lantai ?? 1) : (fallback.lantai ?? 1)" placeholder="Lantai gedung (1, 2, …)" />
                    </div>

                    <x-ui.input label="Lokasi / Catatan Posisi" name="lokasi" x-bind:value="editData ? (editData.lokasi ?? '') : (fallback.lokasi ?? '')" placeholder="Misal: Dekat tangga barat / Koridor utara" />

                    <!-- Dimensi Ruangan -->
                    <div class="border border-[#DEE2E7] rounded-2xl p-4 bg-[#F7F8F9]">
                        <span class="text-xs font-bold text-[#181B21] block mb-2">Dimensi Ruangan (Meter)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.input label="Panjang (m)" type="number" step="0.01" name="panjang_m"
                                x-bind:value="editData ? (editData.panjang_m ?? 0) : (fallback.panjang_m ?? 0)" placeholder="0" />
                            <x-ui.input label="Lebar (m)" type="number" step="0.01" name="lebar_m"
                                x-bind:value="editData ? (editData.lebar_m ?? 0) : (fallback.lebar_m ?? 0)" placeholder="0" />
                        </div>
                        <p class="text-xs text-[#495465] mt-2">* Luas ruangan (m²) dihitung otomatis oleh sistem.</p>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-semibold text-[#181B21]">Koordinator Ruangan</span>
                                <span class="text-xs text-[#495465] tabular-nums"
                                    x-text="selectedKoordinator.length > 0 ? selectedKoordinator.length + ' dipilih' : 'Bisa pilih lebih dari satu'"></span>
                            </div>
                            <div role="group" aria-label="Pilih koordinator ruangan"
                                class="max-h-44 overflow-y-auto divide-y divide-[#DEE2E7] border border-[#DEE2E7] rounded-xl bg-white">
                                @forelse ($koordinatorList as $k)
                                    <label class="flex items-center gap-3 px-3.5 py-2.5 min-h-[42px] hover:bg-[#F7F8F9] cursor-pointer text-sm text-[#181B21] transition-colors select-none">
                                        <input type="checkbox"
                                            name="koordinator_id[]"
                                            value="{{ $k->user_id }}"
                                            :checked="selectedKoordinator.includes('{{ $k->user_id }}')"
                                            @change="toggleKoordinator('{{ $k->user_id }}')"
                                            class="w-4 h-4 rounded border-[#DEE2E7] text-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/25 shrink-0 cursor-pointer" />
                                        <span class="font-medium truncate">{{ $k->nama }}</span>
                                    </label>
                                @empty
                                    <div class="px-3.5 py-3 text-xs text-[#495465] italic">
                                        Belum ada akun dosen/tendik aktif yang dapat dipilih.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2"
                        x-bind:value="editData ? (editData.keterangan ?? '') : (fallback.keterangan ?? '')"
                        placeholder="Catatan fungsi ruangan, kapasitas, dll…" />
                </div>

                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Ruangan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>