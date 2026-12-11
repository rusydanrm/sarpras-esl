<x-layouts.app title="Maintenance & Repair">
    <div x-data="{
        catatModalOpen: {{ $errors->any() && old('_modal') === 'catat_servis' ? 'true' : 'false' }},
        bukaCatatServis(barangId = null) {
            this.catatModalOpen = true;
            if (barangId) {
                this.$nextTick(() => {
                    const el = document.getElementById('barang_id_select');
                    if (el) {
                        el.value = barangId;
                    }
                });
            }
        },
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('rekomendasi.index') }}?' + params;
            
            document.getElementById('btnEksporExcel').href = '{{ route('rekomendasi.excel') }}?' + params;
            document.getElementById('btnEksporPdf').href = '{{ route('rekomendasi.pdf') }}?' + params;

            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectGedung').value = '';
            document.getElementById('selectJenis').value = '';
            document.getElementById('selectKondisi').value = '';
            document.getElementById('selectUsia').value = '';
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

        <!-- Page Header ala Spark Admin -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Maintenance &amp; Repair (MR)</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (in_array(auth()->user()->role, ['admin', 'teknisi']))
                    <x-ui.button type="button" variant="primary" size="sm" @click="bukaCatatServis()">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Catat Pemeliharaan</span>
                    </x-ui.button>
                @endif
                <x-ui.button id="btnEksporExcel" href="{{ route('rekomendasi.excel', $filter) }}" variant="excel" size="sm">
                    <x-heroicon-o-table-cells class="w-4 h-4 stroke-2" />
                    <span>Ekspor Excel</span>
                </x-ui.button>
                <x-ui.button id="btnEksporPdf" href="{{ route('rekomendasi.pdf', $filter) }}" variant="pdf" size="sm">
                    <x-heroicon-o-document-text class="w-4 h-4 stroke-2" />
                    <span>Ekspor PDF</span>
                </x-ui.button>
            </div>
        </div>

        <!-- Success & Error Alerts -->
        @if (session('success'))
            <div role="status"
                class="mb-5 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">{{ session('success') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert"
                class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3 text-sm text-red-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center text-red-600 shrink-0 mt-0.5">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <h2 class="font-bold mb-1 text-sm">Terdapat beberapa kesalahan:</h2>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Bento Grid Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 tabular-nums">
            <!-- Card 1: Total Unit -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Unit Aset</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center text-[#181B21]">
                        <x-heroicon-o-archive-box class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#181B21] tracking-tight">
                    {{ number_format($totalUnit, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                </div>
            </div>

            <!-- Card 2: Kondisi Baik -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-emerald-700">Kondisi Baik</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600">
                        <x-heroicon-o-check-circle class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-emerald-600 tracking-tight">
                    {{ number_format($totalBaik, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                </div>
            </div>

            <!-- Card 3: Perlu Servis / Perbaikan -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-amber-700">Perlu Perbaikan (MR)</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                        <x-heroicon-o-wrench-screwdriver class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-amber-700 tracking-tight">
                    {{ number_format($totalPerluPerbaikan, 0, ',', '.') }} <span class="text-sm font-semibold text-[#495465]">Unit</span>
                </div>
            </div>

            <!-- Card 4: Total Biaya Servis -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Biaya Servis</span>
                    <span class="w-8 h-8 rounded-xl bg-[#120F8B]/10 flex items-center justify-center text-[#120F8B]">
                        <x-heroicon-o-banknotes class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#181B21] tracking-tight">
                    Rp {{ number_format($totalBiayaServis, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Filter Toolbar (Responsive Grid on Mobile/Tablet, Row on Desktop) -->
        <div class="bg-white rounded-2xl border border-[#DEE2E7] p-3.5 sm:p-4 mb-5 shadow-sm">
            <form id="filterForm" method="GET" @submit.prevent
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:flex xl:items-center gap-3">
                <!-- Search Box -->
                <div class="relative sm:col-span-2 lg:col-span-1 xl:flex-1">
                    <x-heroicon-o-magnifying-glass
                        class="w-4 h-4 text-[#495465] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="search" name="q" id="inputCari" value="{{ $filter['q'] ?? '' }}"
                        placeholder="Cari nama barang, kode, NUP…" aria-label="Cari nama barang, kode, atau NUP" x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-4 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:border-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/15 transition-colors" />
                </div>

                <div class="xl:w-40">
                    <select name="gedung_id" id="selectGedung" aria-label="Filter berdasarkan gedung" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:border-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/15 transition-colors cursor-pointer">
                        <option value="">Semua Gedung</option>
                        @foreach ($gedungList as $g)
                            <option value="{{ $g->gedung_id }}" @selected(($filter['gedung_id'] ?? '') == $g->gedung_id)>
                                {{ $g->nama_gedung }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="xl:w-40">
                    <select name="jenis_id" id="selectJenis" aria-label="Filter berdasarkan kategori barang" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:border-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/15 transition-colors cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j->jenis_id }}" @selected(($filter['jenis_id'] ?? '') == $j->jenis_id)>
                                {{ $j->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="xl:w-44">
                    <select name="kondisi" id="selectKondisi" aria-label="Filter berdasarkan kondisi barang" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:border-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/15 transition-colors cursor-pointer">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" @selected(($filter['kondisi'] ?? '') === 'Baik')>Baik</option>
                        <option value="Rusak Ringan" @selected(($filter['kondisi'] ?? '') === 'Rusak Ringan')>Rusak Ringan</option>
                        <option value="Rusak Berat" @selected(($filter['kondisi'] ?? '') === 'Rusak Berat')>Rusak Berat</option>
                        <option value="Perlu Perbaikan" @selected(($filter['kondisi'] ?? '') === 'Perlu Perbaikan')>Perlu Servis (RR &amp; RB)</option>
                    </select>
                </div>

                <div class="xl:w-36">
                    <select name="usia_min" id="selectUsia" aria-label="Filter berdasarkan usia minimal barang" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:border-[#120F8B] focus:ring-2 focus:ring-[#120F8B]/15 transition-colors cursor-pointer">
                        <option value="">Semua Usia</option>
                        <option value="4" @selected(($filter['usia_min'] ?? '') == '4')>Usia &ge; 4 Thn</option>
                        <option value="5" @selected(($filter['usia_min'] ?? '') == '5')>Usia &ge; 5 Thn</option>
                        <option value="8" @selected(($filter['usia_min'] ?? '') == '8')>Usia &ge; 8 Thn</option>
                    </select>
                </div>

                <x-ui.button type="button" variant="outline" size="sm" @click="resetFilter()" aria-label="Reset filter" class="min-h-[42px]">
                    <x-heroicon-o-arrow-path class="w-4 h-4" />
                    <span>Reset</span>
                </x-ui.button>
            </form>
        </div>

        <!-- Tabel Monitoring MR Container (AJAX Target) -->
        <div id="tabelWrapper" @click="handleTableClick($event)" aria-live="polite">
            @include('rekomendasi._table', ['preview' => $preview])
        </div>

        {{-- Modal Catat Pemeliharaan / Servis --}}
        <x-ui.modal open="catatModalOpen" title="Catat Pemeliharaan / Servis" subtitle="Dokumentasikan tindakan perbaikan, servis rutin, atau penggantian aset" maxWidth="lg" zIndex="z-[60]">
            <form method="POST" action="{{ route('pemeliharaan.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="catat_servis">
                <div class="space-y-4">
                    @if (isset($pengajuanSelesai) && $pengajuanSelesai->count())
                        <div class="pb-4 border-b border-[#DEE2E7]">
                            <x-ui.select label="Tindak Lanjuti dari Pengajuan (Opsional)" id="pilih_pengajuan" onchange="isiDariPengajuan(this)">
                                <option value="">- Catat manual -</option>
                                @foreach ($pengajuanSelesai as $pg)
                                    <option value="{{ $pg->pengajuan_id }}" data-barang="{{ $pg->barang_id }}"
                                        data-jenis="{{ $pg->jenis_pengajuan === 'Pemeliharaan' ? 'Pemeliharaan Rutin' : $pg->jenis_pengajuan }}">
                                        #{{ $pg->pengajuan_id }} - {{ $pg->barang->nama_barang ?? '-' }}
                                        ({{ $pg->jenis_pengajuan }})
                                    </option>
                                @endforeach
                            </x-ui.select>
                            <input type="hidden" name="pengajuan_id" id="pengajuan_id_input">
                        </div>
                    @endif

                    <x-ui.select label="Barang yang Diservis" name="barang_id" id="barang_id_select" required>
                        <option value="">- Pilih Barang -</option>
                        @foreach ($barangList as $b)
                            <option value="{{ $b->barang_id }}">{{ $b->nama_barang }}
                                ({{ $b->ruangan?->nama_ruang ?? 'Tanpa Ruangan' }})</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select label="Jenis Tindakan" name="jenis_tindakan" id="jenis_tindakan_select" required>
                        <option value="Perbaikan">Perbaikan</option>
                        <option value="Pemeliharaan Rutin">Pemeliharaan Rutin</option>
                        <option value="Penggantian">Penggantian</option>
                    </x-ui.select>

                    <x-ui.input label="Uraian Kerusakan / Masalah" name="kerusakan"
                        placeholder="Contoh: Modul power terbakar, ganti filter AC, kabel putus" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.select label="Petugas Teknisi Internal" name="teknisi_id">
                            <option value="">- Pilih Teknisi -</option>
                            @foreach ($teknisiList as $t)
                                <option value="{{ $t->user_id }}">{{ $t->nama }}</option>
                            @endforeach
                        </x-ui.select>
                        <x-ui.select label="Vendor / Servis Eksternal" name="vendor_id">
                            <option value="">- Tidak ada (Internal) -</option>
                            @foreach ($vendorList as $v)
                                <option value="{{ $v->vendor_id }}">{{ $v->nama_vendor }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Biaya Pemeliharaan (Rp)" type="number" name="biaya" min="0"
                            placeholder="0" />
                        <x-ui.input label="Tanggal Tindakan" type="date" name="tanggal_tindakan"
                            value="{{ date('Y-m-d') }}" required />
                    </div>

                    <x-ui.textarea label="Keterangan / Hasil Pemeriksaan" name="keterangan" rows="2"
                        placeholder="Catatan hasil perbaikan, garansi servis, atau suku cadang yang diganti…" />
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="catatModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Riwayat Servis</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>

    <script>
        function isiDariPengajuan(el) {
            const opt = el.options[el.selectedIndex];
            document.getElementById('pengajuan_id_input').value = el.value;
            if (el.value) {
                document.getElementById('barang_id_select').value = opt.dataset.barang;
                document.getElementById('jenis_tindakan_select').value = opt.dataset.jenis;
            }
        }
    </script>
</x-layouts.app>