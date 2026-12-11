@php
    $modalTarget = old('_modal');
    $bolehKelolaBarang = in_array(auth()->user()->role, ['admin', 'dosen_tendik']);
    $oldEditBarang = ($errors->any() && $modalTarget === 'edit') ? [
        'barang_id' => old('_edit_id'),
        'kode_barang' => old('kode_barang'),
        'nup' => old('nup'),
        'nama_barang' => old('nama_barang'),
        'merek_tipe' => old('merek_tipe'),
        'jenis_id' => old('jenis_id'),
        'tahun_perolehan' => old('tahun_perolehan'),
        'masa_manfaat' => old('masa_manfaat'),
        'kondisi_baik' => old('kondisi_baik', 0),
        'kondisi_rusak_ringan' => old('kondisi_rusak_ringan', 0),
        'kondisi_rusak_berat' => old('kondisi_rusak_berat', 0),
        'satuan' => old('satuan'),
        'harga_satuan' => old('harga_satuan'),
        'sumber_dana' => old('sumber_dana'),
        'interval_pemeliharaan_bulan' => old('interval_pemeliharaan_bulan'),
        'keterangan' => old('keterangan'),
    ] : null;
@endphp
<x-layouts.app title="Data Barang">
    <div x-data="{
        modalOpen: {{ $errors->any() && $modalTarget === 'edit' ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($oldEditBarang) }},
        tambahOpen: {{ $errors->any() && $modalTarget === 'tambah' ? 'true' : 'false' }},
        kategoriAktif: '{{ request('jenis_id', '') }}',
        jenisMasaPakaiMap: {{ Illuminate\Support\Js::from($jenisList->pluck('masa_pakai_tahun', 'jenis_id')) }},
        bukaTambah() {
            this.tambahOpen = true;
        },
        pilihKategori(id) {
            this.kategoriAktif = id;
            document.getElementById('inputJenisId').value = id;
            this.terapkanFilter();
        },
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('barang.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectGedung').value = '';
            document.getElementById('selectKondisi').value = '';
            this.pilihKategori('');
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
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Data Barang</h1>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#181B21] shadow-sm tabular-nums">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Total Aset: <strong class="text-[#181B21] font-bold">{{ number_format($totalSemuaBarang, 0, ',', '.') }}</strong> Unit</span>
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'dosen_tendik']))
                    <x-ui.button variant="primary" @click="bukaTambah()">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Tambah Barang</span>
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

        {{-- Category Tabs / Pills --}}
        <div x-data="{
                isDown: false,
                startX: 0,
                scrollLeft: 0,
                dragged: false,
                handleMouseDown(e) {
                    this.isDown = true;
                    this.dragged = false;
                    this.startX = e.pageX - $el.offsetLeft;
                    this.scrollLeft = $el.scrollLeft;
                },
                handleMouseLeave() { this.isDown = false; },
                handleMouseUp() { this.isDown = false; },
                handleMouseMove(e) {
                    if (!this.isDown) return;
                    this.dragged = true;
                    const x = e.pageX - $el.offsetLeft;
                    const walk = (x - this.startX) * 1.5;
                    $el.scrollLeft = this.scrollLeft - walk;
                }
            }"
            @mousedown="handleMouseDown($event)"
            @mouseleave="handleMouseLeave()"
            @mouseup="handleMouseUp()"
            @mousemove="handleMouseMove($event)"
            class="mb-4 overflow-x-auto pb-1 -mx-1 px-1 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden select-none cursor-grab active:cursor-grabbing">
            <div class="flex items-center gap-2 min-w-max p-0.5">
                <button type="button"
                    @click="if (!dragged) pilihKategori('')"
                    :class="kategoriAktif === '' 
                        ? 'bg-[#0A0E2E] text-white shadow-sm font-semibold' 
                        : 'bg-white border border-[#DEE2E7] text-[#495465] hover:bg-[#F7F8F9] hover:text-[#181B21] font-medium'"
                    class="px-3.5 py-2 rounded-xl text-xs transition-colors flex items-center gap-2 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/40">
                    <span>Semua Kategori</span>
                    <span :class="kategoriAktif === '' ? 'bg-[#ffa916] text-[#0A0E2E] font-bold' : 'bg-[#F7F8F9] text-[#495465] font-semibold'"
                        class="text-xs px-2 py-0.5 rounded-full transition-colors tabular-nums">
                        {{ $totalSemuaBarang }}
                    </span>
                </button>

                @foreach ($kategoriTabs as $kat)
                    <button type="button"
                        @click="if (!dragged) pilihKategori('{{ $kat->jenis_id }}')"
                        :class="kategoriAktif == '{{ $kat->jenis_id }}' 
                            ? 'bg-[#0A0E2E] text-white shadow-sm font-semibold' 
                            : 'bg-white border border-[#DEE2E7] text-[#495465] hover:bg-[#F7F8F9] hover:text-[#181B21] font-medium'"
                        class="px-3.5 py-2 rounded-xl text-xs transition-colors flex items-center gap-2 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/40">
                        <span>{{ $kat->nama_jenis }}</span>
                        <span :class="kategoriAktif == '{{ $kat->jenis_id }}' ? 'bg-[#ffa916] text-[#0A0E2E] font-bold' : 'bg-[#F7F8F9] text-[#495465] font-semibold'"
                            class="text-xs px-2 py-0.5 rounded-full transition-colors tabular-nums">
                            {{ $kat->total_unit }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="bg-white rounded-2xl border border-[#DEE2E7] p-3.5 sm:p-4 mb-5 shadow-sm">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:items-center gap-3">
                <input type="hidden" name="jenis_id" id="inputJenisId" value="{{ request('jenis_id') }}">
                
                <!-- Search Input Box -->
                <div class="relative sm:col-span-2 lg:flex-1">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-[#495465] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="cari" id="inputCari" value="{{ request('cari') }}" 
                        placeholder="Cari nama barang, kode, merek…"
                        aria-label="Cari nama barang, kode, atau merek"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-4 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium" />
                </div>

                <!-- Dropdown Filters -->
                <div class="w-full lg:w-48">
                    <select name="gedung_id" id="selectGedung" aria-label="Filter berdasarkan gedung" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer">
                        <option value="">Semua Gedung</option>
                        @foreach ($gedungList as $g)
                            <option value="{{ $g->gedung_id }}" @selected(request('gedung_id') == $g->gedung_id)>{{ $g->nama_gedung }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-44">
                    <select name="kondisi" id="selectKondisi" aria-label="Filter berdasarkan kondisi barang" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer">
                        <option value="">Semua Kondisi</option>
                        @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                            <option value="{{ $k }}" @selected(request('kondisi') == $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button" 
                    @click="resetFilter()"
                    aria-label="Reset filter"
                    title="Reset filter"
                    class="sm:col-span-2 lg:col-span-1 lg:w-auto px-3.5 py-2.5 min-h-[42px] text-xs sm:text-sm text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl font-semibold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/25">
                    <x-heroicon-o-arrow-path class="w-4 h-4" />
                    <span>Reset</span>
                </button>
            </form>
        </div>

        <!-- Tabel Container (AJAX Target) -->
        <div id="tabelWrapper" @click="handleTableClick($event)">
            @include('barang._table', ['barang' => $barang])
        </div>

        {{-- Modal Edit Barang --}}
        <x-ui.modal open="modalOpen" title="Edit Data Barang" maxWidth="lg">
            <form method="POST" :action="editData ? `/barang/${editData.barang_id}` : ''">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="_edit_id" :value="editData?.barang_id ?? ''">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Kode Barang" name="kode_barang" x-bind:value="editData?.kode_barang ?? ''" placeholder="Contoh: 3.05.01.04.001" />
                        <x-ui.input label="NUP" name="nup" x-bind:value="editData?.nup ?? ''" placeholder="Nomor Urut Pendaftaran" />
                    </div>

                    <x-ui.input label="Nama Barang" name="nama_barang" x-bind:value="editData?.nama_barang ?? ''" required placeholder="Nama lengkap inventaris" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Merek / Tipe" name="merek_tipe" x-bind:value="editData?.merek_tipe ?? ''" placeholder="Contoh: Asus Vivobook / Daikin 1PK" />
                        <x-ui.select label="Kategori / Jenis" name="jenis_id" x-bind:value="editData?.jenis_id ?? ''" x-on:change="if (editData) editData.jenis_id = $event.target.value">
                            <option value="">- Pilih Kategori -</option>
                            @foreach ($jenisList as $j)
                                <option value="{{ $j->jenis_id }}">{{ $j->nama_jenis }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.select label="Tahun Perolehan" name="tahun_perolehan" x-bind:value="editData?.tahun_perolehan ?? ''">
                            <option value="">- Pilih Tahun -</option>
                            @for ($y = date('Y'); $y >= 1990; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </x-ui.select>
                        <div>
                            <x-ui.input label="Masa Manfaat Khusus (Thn)" type="number" name="masa_manfaat" min="1" max="50"
                                x-bind:value="editData?.masa_manfaat ?? ''"
                                x-bind:placeholder="'Otomatis: ' + (jenisMasaPakaiMap[editData?.jenis_id] ?? 5) + ' thn'" />
                            <p class="text-xs text-[#495465] mt-1">Kosongkan agar otomatis ikut kategori/default (5 thn).</p>
                        </div>
                    </div>

                    <!-- Kondisi & Unit Group -->
                    <div class="border border-[#DEE2E7] rounded-2xl p-4 bg-[#F7F8F9]">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-[#181B21]">Kondisi & Jumlah Unit</span>
                            <span class="text-xs bg-[#0A0E2E] text-white px-2.5 py-0.5 rounded-full font-bold tabular-nums">
                                Total: <span x-text="(parseInt(editData?.kondisi_baik)||0) + (parseInt(editData?.kondisi_rusak_ringan)||0) + (parseInt(editData?.kondisi_rusak_berat)||0)"></span> Unit
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="edit_kondisi_baik" class="text-xs font-semibold text-emerald-700 block mb-1.5">Baik</label>
                                <input type="number" id="edit_kondisi_baik" name="kondisi_baik" min="0" x-bind:value="editData?.kondisi_baik ?? 0"
                                    x-on:input="if (editData) editData.kondisi_baik = $event.target.value" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                            <div>
                                <label for="edit_kondisi_rr" class="text-xs font-semibold text-amber-700 block mb-1.5">Rusak Ringan</label>
                                <input type="number" id="edit_kondisi_rr" name="kondisi_rusak_ringan" min="0" x-bind:value="editData?.kondisi_rusak_ringan ?? 0"
                                    x-on:input="if (editData) editData.kondisi_rusak_ringan = $event.target.value" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                            <div>
                                <label for="edit_kondisi_rb" class="text-xs font-semibold text-rose-700 block mb-1.5">Rusak Berat</label>
                                <input type="number" id="edit_kondisi_rb" name="kondisi_rusak_berat" min="0" x-bind:value="editData?.kondisi_rusak_berat ?? 0"
                                    x-on:input="if (editData) editData.kondisi_rusak_berat = $event.target.value" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Satuan" name="satuan" x-bind:value="editData?.satuan ?? ''" placeholder="unit / buah / set" />
                        <x-ui.input label="Harga Satuan (Rp)" type="number" name="harga_satuan" x-bind:value="editData?.harga_satuan ?? 0" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Sumber Dana" name="sumber_dana" x-bind:value="editData?.sumber_dana ?? ''" placeholder="BOPTN / RKAT / Hibah" />
                        <x-ui.input label="Jadwal Servis (bulan)" type="number" name="interval_pemeliharaan_bulan"
                            x-bind:value="editData?.interval_pemeliharaan_bulan ?? ''"
                            placeholder="Contoh: 3 untuk AC tiap 3 bln" />
                    </div>

                    <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2"
                        x-bind:value="editData?.keterangan ?? ''"
                        placeholder="Catatan khusus atau spesifikasi teknis barang…" />
                </div>

                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        {{-- Modal Tambah Barang --}}
        @if ($bolehKelolaBarang)
        @php $isTambahOld = $modalTarget === 'tambah'; @endphp
        <x-ui.modal open="tambahOpen" title="Tambah Barang Baru" maxWidth="lg">
            <form method="POST" action="{{ route('barang.store-global') }}"
                x-data="{
                    baik: {{ (int) ($isTambahOld ? old('kondisi_baik', 1) : 1) }},
                    rr: {{ (int) ($isTambahOld ? old('kondisi_rusak_ringan', 0) : 0) }},
                    rb: {{ (int) ($isTambahOld ? old('kondisi_rusak_berat', 0) : 0) }},
                    jenisId: '{{ $isTambahOld ? old('jenis_id', '') : '' }}'
                }">
                @csrf
                <input type="hidden" name="_modal" value="tambah">
                <div class="space-y-4">
                    <x-ui.select label="Penempatan Ruangan" name="ruangan_id" required>
                        <option value="">- Pilih Ruangan Tujuan -</option>
                        @foreach ($ruanganList as $r)
                            <option value="{{ $r->ruangan_id }}" @selected($isTambahOld && old('ruangan_id') == $r->ruangan_id)>{{ $r->nama_ruang }} ({{ $r->gedung->nama_gedung }})</option>
                        @endforeach
                    </x-ui.select>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Kode Barang" name="kode_barang" value="{{ $isTambahOld ? old('kode_barang') : '' }}" placeholder="Contoh: 3.05.01.04.001" />
                        <x-ui.input label="NUP" name="nup" value="{{ $isTambahOld ? old('nup') : '' }}" placeholder="Nomor Urut Pendaftaran" />
                    </div>

                    <x-ui.input label="Nama Barang" name="nama_barang" value="{{ $isTambahOld ? old('nama_barang') : '' }}" required placeholder="Nama lengkap barang inventaris" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Merek / Tipe" name="merek_tipe" value="{{ $isTambahOld ? old('merek_tipe') : '' }}" placeholder="Contoh: Asus Vivobook / Daikin 1PK" />
                        <x-ui.select label="Kategori / Jenis" name="jenis_id" x-model="jenisId">
                            <option value="">- Pilih Kategori -</option>
                            @foreach ($jenisList as $j)
                                <option value="{{ $j->jenis_id }}">{{ $j->nama_jenis }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.select label="Tahun Perolehan" name="tahun_perolehan">
                            <option value="">- Pilih Tahun -</option>
                            @for ($y = date('Y'); $y >= 1990; $y--)
                                <option value="{{ $y }}" @selected($isTambahOld && old('tahun_perolehan') == $y)>{{ $y }}</option>
                            @endfor
                        </x-ui.select>
                        <div>
                            <x-ui.input label="Masa Manfaat Khusus (Thn)" type="number" name="masa_manfaat" min="1" max="50"
                                value="{{ $isTambahOld ? old('masa_manfaat') : '' }}"
                                x-bind:placeholder="'Otomatis: ' + (jenisMasaPakaiMap[jenisId] ?? 5) + ' thn'" />
                            <p class="text-xs text-[#495465] mt-1">Kosongkan agar otomatis ikut kategori/default (5 thn).</p>
                        </div>
                    </div>

                    <!-- Kondisi & Unit Group -->
                    <div class="border border-[#DEE2E7] rounded-2xl p-4 bg-[#F7F8F9]">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-[#181B21]">Kondisi & Jumlah Unit</span>
                            <span class="text-xs bg-[#0A0E2E] text-white px-2.5 py-0.5 rounded-full font-bold tabular-nums">
                                Total: <span x-text="(parseInt(baik)||0) + (parseInt(rr)||0) + (parseInt(rb)||0)"></span> Unit
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="tambah_kondisi_baik" class="text-xs font-semibold text-emerald-700 block mb-1.5">Baik</label>
                                <input type="number" id="tambah_kondisi_baik" name="kondisi_baik" min="0" x-model="baik" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                            <div>
                                <label for="tambah_kondisi_rr" class="text-xs font-semibold text-amber-700 block mb-1.5">Rusak Ringan</label>
                                <input type="number" id="tambah_kondisi_rr" name="kondisi_rusak_ringan" min="0" x-model="rr" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                            <div>
                                <label for="tambah_kondisi_rb" class="text-xs font-semibold text-rose-700 block mb-1.5">Rusak Berat</label>
                                <input type="number" id="tambah_kondisi_rb" name="kondisi_rusak_berat" min="0" x-model="rb" required
                                    class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Satuan" name="satuan" value="{{ $isTambahOld ? old('satuan') : '' }}" placeholder="unit / buah / set" />
                        <x-ui.input label="Harga Satuan (Rp)" type="number" name="harga_satuan" value="{{ $isTambahOld ? old('harga_satuan', 0) : 0 }}" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Sumber Dana" name="sumber_dana" value="{{ $isTambahOld ? old('sumber_dana') : '' }}" placeholder="BOPTN / RKAT / Hibah" />
                        <x-ui.input label="Jadwal Servis (bulan)" type="number" name="interval_pemeliharaan_bulan"
                            value="{{ $isTambahOld ? old('interval_pemeliharaan_bulan') : '' }}"
                            placeholder="Contoh: 3 untuk AC tiap 3 bln" />
                    </div>

                    <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2"
                        placeholder="Catatan khusus atau rincian spesifikasi barang…">{{ $isTambahOld ? old('keterangan') : '' }}</x-ui.textarea>
                </div>

                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="tambahOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Barang</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
        @endif
    </div>
</x-layouts.app>