@php
    $modalTarget = old('_modal');
    $oldKendaraanPayload = fn () => [
        'kendaraan_id' => old('_edit_id'),
        'nama_kendaraan' => old('nama_kendaraan'),
        'plat_nomor' => old('plat_nomor'),
        'jenis_kendaraan' => old('jenis_kendaraan', 'Mobil'),
        'kode_barang' => old('kode_barang'),
        'nup' => old('nup'),
        'model_kendaraan' => old('model_kendaraan'),
        'merek_tipe' => old('merek_tipe'),
        'no_rangka' => old('no_rangka'),
        'no_mesin' => old('no_mesin'),
        'tahun_perolehan' => old('tahun_perolehan'),
        'sumber_dana' => old('sumber_dana', 'DM'),
        'harga_perolehan' => old('harga_perolehan'),
        'masa_manfaat' => old('masa_manfaat', 7),
        'kondisi' => old('kondisi', 'Baik'),
        'status' => old('status', 'Tersedia'),
        'penanggung_jawab' => old('penanggung_jawab'),
        'interval_servis_bulan' => old('interval_servis_bulan', 6),
        'tanggal_servis_terakhir' => old('tanggal_servis_terakhir'),
        'tanggal_pajak_stnk' => old('tanggal_pajak_stnk'),
        'keterangan' => old('keterangan'),
    ];
    $oldEditKendaraan = ($errors->any() && $modalTarget === 'edit_kendaraan') ? $oldKendaraanPayload() : null;
    $oldTambahKendaraan = ($errors->any() && $modalTarget === 'tambah_kendaraan') ? $oldKendaraanPayload() : [];
    $oldTargetServis = ($errors->any() && $modalTarget === 'catat_servis') ? [
        'kendaraan_id' => old('_kendaraan_id'),
        'nama_kendaraan' => old('_kendaraan_nama'),
        'plat_nomor' => old('_kendaraan_plat'),
    ] : null;
@endphp
<x-layouts.app title="Transportasi">
    <div x-data="{
        modalOpen: {{ $errors->any() && in_array($modalTarget, ['tambah_kendaraan', 'edit_kendaraan']) ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($oldEditKendaraan) }},
        fallback: {{ Illuminate\Support\Js::from($oldTambahKendaraan) }},
        servisModalOpen: {{ $errors->any() && $modalTarget === 'catat_servis' ? 'true' : 'false' }},
        targetKendaraan: {{ Illuminate\Support\Js::from($oldTargetServis) }},
        riwayatModalOpen: false,
        riwayatData: null,
        loadingRiwayat: false,
        riwayatError: '',

        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('transportasi.index') }}?' + params;

            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },

        bukaCatatServis(kendaraan) {
            this.targetKendaraan = kendaraan;
            this.servisModalOpen = true;
        },

        async bukaRiwayat(kendaraanId) {
            this.riwayatModalOpen = true;
            this.loadingRiwayat = true;
            this.riwayatData = null;
            this.riwayatError = '';

            try {
                const res = await fetch(`/transportasi/${kendaraanId}/riwayat`);
                if (!res.ok) throw new Error('HTTP ' + res.status);
                this.riwayatData = await res.json();
            } catch (e) {
                this.riwayatError = 'Gagal memuat riwayat servis kendaraan. Silakan tutup dan coba kembali.';
            } finally {
                this.loadingRiwayat = false;
            }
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

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Transportasi &amp; Armada Operasional</h1>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#181B21] shadow-sm tabular-nums">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Total: <strong class="text-[#181B21] font-bold">{{ $totalKendaraan }}</strong> Armada</span>
                </div>

                @if (auth()->user()->role === 'admin')
                    <x-ui.button type="button" variant="primary" size="sm" @click="modalOpen = true; editData = null; fallback = {}">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Tambah Kendaraan</span>
                    </x-ui.button>
                @endif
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

        <!-- 4 Bento KPI Metric Cards ala Spark Admin -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Card 1: Total Armada -->
            <div class="bg-white p-5 rounded-2xl border border-[#DEE2E7] shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Kendaraan</span>
                    <div class="w-9 h-9 rounded-xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                        <x-heroicon-o-truck class="w-5 h-5" />
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-[#0A0E2E] tracking-tight">{{ $totalKendaraan }}</div>
            </div>

            <!-- Card 2: Siap Operasional -->
            <div class="bg-white p-5 rounded-2xl border border-[#DEE2E7] shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Siap Operasional</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200/60 flex items-center justify-center text-emerald-600">
                        <x-heroicon-o-check-badge class="w-5 h-5" />
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-emerald-600 tracking-tight">{{ $kendaraanTersedia }}</div>
                    <div class="flex items-center gap-1.5 mt-1 text-xs text-emerald-700">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ $totalKendaraan > 0 ? round(($kendaraanTersedia / $totalKendaraan) * 100) : 0 }}% siap jalan</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Perlu Servis Segera -->
            <div class="bg-white p-5 rounded-2xl border border-[#DEE2E7] shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Perlu Servis Segera</span>
                    <div class="w-9 h-9 rounded-xl @if($kendaraanPerluServis > 0) bg-rose-50 border-rose-200/60 text-rose-600 @else bg-slate-50 border-slate-200 text-slate-500 @endif border flex items-center justify-center">
                        <x-heroicon-o-wrench-screwdriver class="w-5 h-5" />
                    </div>
                </div>
                <div class="text-2xl font-extrabold @if($kendaraanPerluServis > 0) text-rose-600 @else text-[#0A0E2E] @endif tracking-tight">
                    {{ $kendaraanPerluServis }}
                </div>
            </div>

            <!-- Card 4: Biaya Servis Tahun Ini -->
            <div class="bg-white p-5 rounded-2xl border border-[#DEE2E7] shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Biaya Servis ({{ date('Y') }})</span>
                    <div class="w-9 h-9 rounded-xl bg-[#0A0E2E] text-[#ffa916] flex items-center justify-center shadow-sm">
                        <x-heroicon-o-banknotes class="w-5 h-5" />
                    </div>
                </div>
                <div class="text-xl font-extrabold text-[#0A0E2E] tracking-tight">
                    Rp {{ number_format($totalBiayaServisTahunIni, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Filter Toolbar Card ala Spark Admin -->
        <div class="bg-white p-4 rounded-2xl border border-[#DEE2E7] shadow-sm mb-5">
            <form id="filterForm" method="GET" @submit.prevent class="flex flex-wrap items-center gap-3">
                <!-- Search Box -->
        <!-- Filter Toolbar Card -->
        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#DEE2E7] shadow-sm mb-5">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:flex xl:items-center gap-3">
                <!-- Search Box -->
                <div class="relative sm:col-span-2 lg:col-span-1 xl:flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                        placeholder="Cari nama kendaraan, plat nomor, driver…"
                        aria-label="Cari nama kendaraan, plat nomor, atau driver"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>

                <!-- Filter Jenis -->
                <div class="xl:w-44">
                    <select name="jenis_kendaraan" aria-label="Filter berdasarkan jenis kendaraan" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Jenis</option>
                        @foreach (['Mobil', 'Motor', 'Bus/Minibus', 'Lainnya'] as $jk)
                            <option value="{{ $jk }}" @selected(($filter['jenis_kendaraan'] ?? '') === $jk)>{{ $jk }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status Operasional -->
                <div class="xl:w-44">
                    <select name="status" aria-label="Filter status operasional kendaraan" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Status</option>
                        @foreach (['Tersedia', 'Digunakan', 'Dalam Perawatan'] as $st)
                            <option value="{{ $st }}" @selected(($filter['status'] ?? '') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status Servis -->
                <div class="xl:w-48">
                    <select name="status_servis" aria-label="Filter jadwal servis kendaraan" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Jadwal Servis</option>
                        <option value="Jatuh Tempo" @selected(($filter['status_servis'] ?? '') === 'Jatuh Tempo')>Jatuh Tempo (Darurat)</option>
                        <option value="Mendekati Servis" @selected(($filter['status_servis'] ?? '') === 'Mendekati Servis')>Mendekati Servis</option>
                        <option value="Aman" @selected(($filter['status_servis'] ?? '') === 'Aman')>Jadwal Aman</option>
                    </select>
                </div>

                <!-- Reset Button -->
                @if (!empty($filter['q']) || !empty($filter['jenis_kendaraan']) || !empty($filter['status']) || !empty($filter['status_servis']))
                    <x-ui.button href="{{ route('transportasi.index') }}" variant="danger-light" size="sm" class="min-h-[42px]">
                        <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                        <span>Reset</span>
                    </x-ui.button>
                @endif
            </form>
        </div>

        <!-- Tabel Data -->
        <div id="tabelWrapper" aria-live="polite">
            @include('transportasi._table', ['kendaraanList' => $kendaraanList])
        </div>

        <!-- Modal Tambah / Edit Kendaraan -->
        <x-ui.modal open="modalOpen" titleExpr="editData ? 'Edit Kendaraan Dinas' : 'Tambah Kendaraan Dinas Baru'" maxWidth="2xl">
            <form method="POST" enctype="multipart/form-data"
                :action="editData ? `/transportasi/${editData.kendaraan_id}` : '{{ route('transportasi.store') }}'">
                @csrf
                <input type="hidden" name="_modal" :value="editData ? 'edit_kendaraan' : 'tambah_kendaraan'">
                <input type="hidden" name="_edit_id" :value="editData?.kendaraan_id ?? ''">
                <template x-if="editData"><input type="hidden" name="_method" value="PUT"></template>

                <div class="space-y-5">
                    <!-- Section 1: Identitas Utama -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#120F8B] mb-3">1. Identitas Kendaraan</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <x-ui.input label="Nama Kendaraan" name="nama_kendaraan"
                                    x-bind:value="editData ? (editData.nama_kendaraan ?? '') : (fallback.nama_kendaraan ?? '')"
                                    placeholder="Contoh: Mobil Operasional Departemen" required />
                            </div>

                            <div>
                                <x-ui.input label="Nomor Polisi (Plat)" name="plat_nomor"
                                    x-bind:value="editData ? (editData.plat_nomor ?? '') : (fallback.plat_nomor ?? '')" placeholder="Contoh: F 1057 JH"
                                    required />
                            </div>

                            <div>
                                <x-ui.select label="Jenis Angkutan" name="jenis_kendaraan"
                                    x-bind:value="editData ? (editData.jenis_kendaraan ?? 'Mobil') : (fallback.jenis_kendaraan ?? 'Mobil')" required>
                                    <option value="Mobil">Mobil</option>
                                    <option value="Bus/Minibus">Minibus / Bus</option>
                                    <option value="Motor">Motor</option>
                                    <option value="Lainnya">Lainnya</option>
                                </x-ui.select>
                            </div>

                            <div>
                                <x-ui.input label="Kode Barang" name="kode_barang"
                                    x-bind:value="editData ? (editData.kode_barang ?? '') : (fallback.kode_barang ?? '')" placeholder="Contoh: 3020102003" />
                            </div>

                            <div>
                                <x-ui.input label="NUP" name="nup"
                                    x-bind:value="editData ? (editData.nup ?? '') : (fallback.nup ?? '')" placeholder="Contoh: 388" />
                            </div>

                            <div>
                                <x-ui.input label="Model Kendaraan" name="model_kendaraan"
                                    x-bind:value="editData ? (editData.model_kendaraan ?? '') : (fallback.model_kendaraan ?? '')" placeholder="Contoh: MPV, Minibus, Sedan" />
                            </div>

                            <div>
                                <x-ui.input label="Merek / Tipe / Spesifikasi" name="merek_tipe"
                                    x-bind:value="editData ? (editData.merek_tipe ?? '') : (fallback.merek_tipe ?? '')" placeholder="Contoh: Toyota Avanza 1.3 G" />
                            </div>

                            <div>
                                <x-ui.input label="No. Rangka" name="no_rangka"
                                    x-bind:value="editData ? (editData.no_rangka ?? '') : (fallback.no_rangka ?? '')" placeholder="Nomor rangka mesin" />
                            </div>

                            <div>
                                <x-ui.input label="No. Mesin" name="no_mesin"
                                    x-bind:value="editData ? (editData.no_mesin ?? '') : (fallback.no_mesin ?? '')" placeholder="Nomor blok mesin" />
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-[#495465] mb-1">Foto Fisik Kendaraan</label>
                                <input type="file" name="foto" accept="image/*"
                                    class="w-full text-xs text-[#0A0E2E] file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#0A0E2E] file:text-[#ffa916] hover:file:bg-[#120F8B] border border-[#DEE2E7] rounded-xl cursor-pointer bg-white p-1" />
                                <span class="text-xs text-[#495465] mt-1 block">Format: JPG, PNG, WEBP (Maksimal 3MB). Kosongkan jika tidak mengganti foto.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Data Perolehan & Nilai -->
                    <div class="pt-4 border-t border-[#DEE2E7]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#120F8B] mb-3">2. Data Perolehan &amp; Valuasi</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <x-ui.input type="number" label="Tahun Perolehan" name="tahun_perolehan"
                                    x-bind:value="editData ? (editData.tahun_perolehan ?? '') : (fallback.tahun_perolehan ?? '')" placeholder="Contoh: 2019"
                                    min="1980" max="{{ date('Y') + 1 }}" />
                            </div>

                            <div>
                                <x-ui.input label="Sumber Dana" name="sumber_dana"
                                    x-bind:value="editData ? (editData.sumber_dana ?? '') : (fallback.sumber_dana ?? 'DM')" placeholder="Contoh: DM, BOPTN" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Harga Perolehan (Rp)" name="harga_perolehan"
                                    x-bind:value="editData ? (editData.harga_perolehan ?? '') : (fallback.harga_perolehan ?? '')" placeholder="Contoh: 250000000" min="0" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Masa Manfaat (Tahun)" name="masa_manfaat"
                                    x-bind:value="editData ? (editData.masa_manfaat || 7) : (fallback.masa_manfaat || 7)" min="1" max="30" />
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Operasional & Servis -->
                    <div class="pt-4 border-t border-[#DEE2E7]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#120F8B] mb-3">3. Operasional &amp; Servis Berkala</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <x-ui.select label="Kondisi Fisik" name="kondisi"
                                    x-bind:value="editData ? (editData.kondisi ?? 'Baik') : (fallback.kondisi ?? 'Baik')" required>
                                    <option value="Baik">B (Baik)</option>
                                    <option value="Rusak Ringan">RR (Rusak Ringan)</option>
                                    <option value="Rusak Berat">RB (Rusak Berat)</option>
                                </x-ui.select>
                            </div>

                            <div>
                                <x-ui.select label="Status Operasional" name="status"
                                    x-bind:value="editData ? (editData.status ?? 'Tersedia') : (fallback.status ?? 'Tersedia')" required>
                                    <option value="Tersedia">Tersedia</option>
                                    <option value="Digunakan">Digunakan</option>
                                    <option value="Dalam Perawatan">Dalam Perawatan</option>
                                </x-ui.select>
                            </div>

                            <div>
                                <x-ui.input label="Penanggung Jawab / Driver" name="penanggung_jawab"
                                    x-bind:value="editData ? (editData.penanggung_jawab ?? '') : (fallback.penanggung_jawab ?? '')" placeholder="Nama staf driver" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Interval Servis (Bulan)" name="interval_servis_bulan"
                                    x-bind:value="editData ? (editData.interval_servis_bulan ?? 6) : (fallback.interval_servis_bulan ?? 6)" min="1" max="36" required />
                            </div>

                            <div>
                                <x-ui.input type="date" label="Tanggal Servis Terakhir" name="tanggal_servis_terakhir"
                                    x-bind:value="editData ? (editData.tanggal_servis_terakhir ? editData.tanggal_servis_terakhir.substring(0,10) : '') : (fallback.tanggal_servis_terakhir ?? '')" />
                            </div>

                            <div>
                                <x-ui.input type="date" label="Pajak STNK Tahunan" name="tanggal_pajak_stnk"
                                    x-bind:value="editData ? (editData.tanggal_pajak_stnk ? editData.tanggal_pajak_stnk.substring(0,10) : '') : (fallback.tanggal_pajak_stnk ?? '')" />
                            </div>

                            <div class="sm:col-span-2">
                                <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2"
                                    x-bind:value="editData ? (editData.keterangan ?? '') : (fallback.keterangan ?? '')"
                                    placeholder="Catatan tambahan kondisi kendaraan…" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 mt-5 pt-3.5 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Kendaraan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Modal Catat Servis Cepat -->
        <x-ui.modal open="servisModalOpen" title="Catat Servis Kendaraan" maxWidth="md" zIndex="z-[60]">
            <p class="text-xs font-semibold text-[#495465] -mt-3 mb-4" x-show="targetKendaraan" x-text="targetKendaraan ? `${targetKendaraan.nama_kendaraan} (${targetKendaraan.plat_nomor})` : ''"></p>

            @php $isServisOld = $modalTarget === 'catat_servis'; @endphp
            <form method="POST"
                :action="targetKendaraan ? `/transportasi/${targetKendaraan.kendaraan_id}/servis` : '#'">
                @csrf
                <input type="hidden" name="_modal" value="catat_servis">
                <input type="hidden" name="_kendaraan_id" :value="targetKendaraan?.kendaraan_id ?? ''">
                <input type="hidden" name="_kendaraan_nama" :value="targetKendaraan?.nama_kendaraan ?? ''">
                <input type="hidden" name="_kendaraan_plat" :value="targetKendaraan?.plat_nomor ?? ''">
                <div class="space-y-3.5">
                    <div>
                        <x-ui.input type="date" label="Tanggal Servis" name="tanggal_servis" value="{{ $isServisOld ? old('tanggal_servis', date('Y-m-d')) : date('Y-m-d') }}" required />
                    </div>

                    <div>
                        <x-ui.select label="Jenis Tindakan Servis" name="jenis_servis" required>
                            <option value="Servis Rutin" @selected($isServisOld && old('jenis_servis') === 'Servis Rutin')>Servis Rutin Berkala</option>
                            <option value="Ganti Oli" @selected($isServisOld && old('jenis_servis') === 'Ganti Oli')>Ganti Oli &amp; Filter</option>
                            <option value="Perbaikan Mesin" @selected($isServisOld && old('jenis_servis') === 'Perbaikan Mesin')>Perbaikan Mesin / Transmisi</option>
                            <option value="Ganti Ban/Aki" @selected($isServisOld && old('jenis_servis') === 'Ganti Ban/Aki')>Ganti Ban / Aki</option>
                            <option value="Uji Emisi / KIR" @selected($isServisOld && old('jenis_servis') === 'Uji Emisi / KIR')>Uji Emisi / KIR</option>
                            <option value="Lainnya" @selected($isServisOld && old('jenis_servis') === 'Lainnya')>Lainnya</option>
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <x-ui.input type="number" label="Kilometer (Odometer)" name="odometer_km" value="{{ $isServisOld ? old('odometer_km') : '' }}" placeholder="Contoh: 45000" min="0" />
                        </div>
                        <div>
                            <x-ui.input type="number" label="Biaya Servis (Rp)" name="biaya" value="{{ $isServisOld ? old('biaya') : '' }}" placeholder="0" min="0" />
                        </div>
                    </div>

                    <div>
                        <x-ui.input label="Bengkel Pelaksana" name="bengkel_pelaksana" value="{{ $isServisOld ? old('bengkel_pelaksana') : '' }}" placeholder="Nama bengkel resmi / rekanan" />
                    </div>

                    <x-ui.textarea label="Catatan Pekerjaan / Suku Cadang" name="catatan" rows="2"
                        placeholder="Rincian perbaikan atau pergantian sparepart…">{{ $isServisOld ? old('catatan') : '' }}</x-ui.textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 mt-5 pt-3.5 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="servisModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Catatan Servis</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Modal Riwayat Servis -->
        <x-ui.modal open="riwayatModalOpen" titleExpr="riwayatData ? `Riwayat Servis: ${riwayatData.kendaraan.nama_kendaraan}` : 'Riwayat Servis'" maxWidth="lg" zIndex="z-[60]">
            <p class="text-xs text-[#495465] -mt-3 mb-4 tabular-nums"
                x-show="riwayatData"
                x-text="riwayatData ? `Plat: ${riwayatData.kendaraan.plat_nomor} • Total: Rp ${new Intl.NumberFormat('id-ID').format(riwayatData.total_biaya)}` : ''">
            </p>

            <!-- Error State (Replaces native alert()) -->
            <div x-show="riwayatError" x-cloak role="alert" class="p-4 mb-4 bg-red-50 border border-red-200 rounded-xl text-xs text-red-800 font-medium flex items-center gap-2.5">
                <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-red-600 shrink-0" />
                <span x-text="riwayatError"></span>
            </div>

            <!-- Loading State -->
            <div x-show="loadingRiwayat" class="py-12 text-center text-[#495465] text-xs">
                <div class="inline-block w-6 h-6 border-2 border-[#120F8B] border-t-transparent rounded-full animate-spin mb-2"></div>
                <div>Memuat log riwayat servis…</div>
            </div>

            <!-- Content -->
            <div x-show="!loadingRiwayat && !riwayatError">
                <template x-if="riwayatData && riwayatData.riwayat.length === 0">
                    <div class="py-10 text-center text-[#495465]">
                        <div class="w-10 h-10 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-2">
                            <x-heroicon-o-document-text class="w-5 h-5 opacity-40" />
                        </div>
                        <p class="text-xs font-semibold text-[#181B21]">Belum ada riwayat servis</p>
                        <p class="text-xs text-[#495465] mt-0.5">Catatan pemeliharaan akan muncul setelah servis dicatat.</p>
                    </div>
                </template>

                <template x-if="riwayatData && riwayatData.riwayat.length > 0">
                    <div class="overflow-x-auto max-h-[360px] border border-[#DEE2E7] rounded-xl bg-white">
                        <table class="w-full text-xs tabular-nums">
                            <thead class="bg-[#F7F8F9] text-[#495465] font-bold text-xs uppercase tracking-wider border-b border-[#DEE2E7] sticky top-0 z-10">
                                <tr>
                                    <th scope="col" class="text-left px-3.5 py-2.5">Tanggal</th>
                                    <th scope="col" class="text-left px-3.5 py-2.5">Tindakan &amp; Catatan</th>
                                    <th scope="col" class="text-left px-3.5 py-2.5">Bengkel</th>
                                    <th scope="col" class="text-right px-3.5 py-2.5">Biaya</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#DEE2E7]">
                                <template x-for="item in riwayatData.riwayat" :key="item.servis_id">
                                    <tr class="hover:bg-[#F7F8F9] transition-colors">
                                        <td class="px-3.5 py-2.5 whitespace-nowrap text-[#181B21] font-medium"
                                            x-text="new Date(item.tanggal_servis).toLocaleDateString('id-ID', {day:'2-digit', month:'2-digit', year:'numeric'})">
                                        </td>
                                        <td class="px-3.5 py-2.5">
                                            <div class="font-bold text-[#181B21]" x-text="item.jenis_servis"></div>
                                            <template x-if="item.catatan">
                                                <div class="text-xs text-[#495465] mt-0.5" x-text="item.catatan"></div>
                                            </template>
                                        </td>
                                        <td class="px-3.5 py-2.5 text-[#495465]" x-text="item.bengkel_pelaksana || '-'"></td>
                                        <td class="px-3.5 py-2.5 text-right font-bold text-[#181B21] whitespace-nowrap"
                                            x-text="`Rp ${new Intl.NumberFormat('id-ID').format(item.biaya)}`"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>

            <div class="flex justify-end mt-4 pt-3 border-t border-[#DEE2E7]">
                <x-ui.button type="button" variant="outline" size="sm" @click="riwayatModalOpen = false">Tutup</x-ui.button>
            </div>
        </x-ui.modal>

    </div>
</x-layouts.app>