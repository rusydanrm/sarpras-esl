@php
    $modalTarget = old('_modal');
    $bolehKelola = auth()->user()->role === 'admin' || $ruangan->dikoordinasiOleh(auth()->id());
    $oldEditRuanganBarang = ($errors->any() && $modalTarget === 'edit') ? [
        'barang_id' => old('_edit_id'),
        'nama_barang' => old('nama_barang'),
        'kode_barang' => old('kode_barang'),
        'nup' => old('nup'),
        'merek_tipe' => old('merek_tipe'),
        'jenis_id' => old('jenis_id'),
        'tahun_perolehan' => old('tahun_perolehan'),
        'masa_manfaat' => old('masa_manfaat'),
        'kondisi_baik' => old('kondisi_baik', 0),
        'kondisi_rusak_ringan' => old('kondisi_rusak_ringan', 0),
        'kondisi_rusak_berat' => old('kondisi_rusak_berat', 0),
        'satuan' => old('satuan'),
        'harga_satuan' => old('harga_satuan', 0),
        'sumber_dana' => old('sumber_dana'),
        'interval_pemeliharaan_bulan' => old('interval_pemeliharaan_bulan'),
        'keterangan' => old('keterangan'),
    ] : null;
    $oldTambahRuanganBarang = ($errors->any() && $modalTarget === 'tambah') ? [
        'nama_barang' => old('nama_barang'),
        'kode_barang' => old('kode_barang'),
        'nup' => old('nup'),
        'merek_tipe' => old('merek_tipe'),
        'tahun_perolehan' => old('tahun_perolehan'),
        'masa_manfaat' => old('masa_manfaat'),
        'satuan' => old('satuan'),
        'harga_satuan' => old('harga_satuan', 0),
        'sumber_dana' => old('sumber_dana'),
        'interval_pemeliharaan_bulan' => old('interval_pemeliharaan_bulan'),
        'keterangan' => old('keterangan'),
    ] : [];
@endphp
<x-layouts.app :title="$ruangan->nama_ruang">
    <div x-data="{
        modalOpen: {{ $bolehKelola && $errors->any() && in_array($modalTarget, ['tambah', 'edit']) ? 'true' : 'false' }},
        editBarang: {{ Illuminate\Support\Js::from($oldEditRuanganBarang) }},
        fallback: {{ Illuminate\Support\Js::from($oldTambahRuanganBarang) }},
        formBaik: {{ (int) ($modalTarget === 'tambah' ? old('kondisi_baik', 1) : 1) }},
        formRR: {{ (int) ($modalTarget === 'tambah' ? old('kondisi_rusak_ringan', 0) : 0) }},
        formRB: {{ (int) ($modalTarget === 'tambah' ? old('kondisi_rusak_berat', 0) : 0) }},
        formJenisId: '{{ $modalTarget === 'tambah' ? old('jenis_id', '') : '' }}',
        jenisMasaPakaiMap: {{ Illuminate\Support\Js::from($jenisList->pluck('masa_pakai_tahun', 'jenis_id')) }}
    }">

        <!-- Navigation Back Link -->
        <div class="mb-4">
            <a href="{{ route('ruangan.index') }}" 
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] bg-white border border-[#DEE2E7] px-3.5 py-2 rounded-xl shadow-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/25">
                <x-heroicon-o-arrow-left class="w-3.5 h-3.5" />
                <span>Kembali ke Daftar Ruangan</span>
            </a>
        </div>

        <!-- Room Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21] mb-1.5">{{ $ruangan->nama_ruang }}</h1>
                <div class="flex flex-wrap items-center gap-2 text-xs text-[#495465] font-medium">
                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#DEE2E7] font-semibold text-[#181B21]">
                        {{ $ruangan->gedung->nama_gedung }}
                    </span>
                    <span>•</span>
                    <span class="tabular-nums">Lantai {{ $ruangan->lantai }}</span>
                    @if ($ruangan->wing)
                        <span>•</span>
                        <span>Wing {{ $ruangan->wing }}</span>
                    @endif
                    @if ($ruangan->kode_ruang)
                        <span>•</span>
                        <span class="font-mono bg-[#F7F8F9] px-2 py-0.5 rounded text-[#495465] font-semibold border border-[#DEE2E7] tabular-nums">
                            {{ $ruangan->kode_ruang }}
                        </span>
                    @endif
                </div>
            </div>

            @if ($bolehKelola)
                <div class="flex items-center gap-2.5">
                    <x-ui.button variant="primary"
                        @click="modalOpen = true; editBarang = null; fallback = {}; formBaik = 1; formRR = 0; formRB = 0; formJenisId = ''">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Tambah Barang</span>
                    </x-ui.button>
                </div>
            @endif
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

        <!-- Bento Grid Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <!-- Card 1: Luas & Dimensi -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Luas & Dimensi</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center text-[#120F8B]">
                        <x-heroicon-o-arrows-pointing-out class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-[#181B21] tracking-tight tabular-nums">
                        {{ number_format($ruangan->luas_m2, 2) }} <span class="text-sm font-semibold text-[#495465]">m²</span>
                    </div>
                    <div class="text-xs text-[#495465] mt-1 font-medium tabular-nums">
                        Panjang {{ $ruangan->panjang_m }} m × Lebar {{ $ruangan->lebar_m }} m
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Barang -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Inventaris</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center text-[#120F8B]">
                        <x-heroicon-o-archive-box class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-[#181B21] tracking-tight tabular-nums">
                        {{ $ruangan->barang->count() }} <span class="text-sm font-semibold text-[#495465]">Jenis</span>
                    </div>
                    <div class="text-xs text-[#495465] mt-1 font-medium tabular-nums">
                        Total Fisik: <strong class="text-[#181B21]">{{ $ruangan->barang->sum('jumlah') }}</strong> Unit
                    </div>
                </div>
            </div>

            <!-- Card 3: Kondisi Barang -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Status Kondisi</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center text-[#120F8B]">
                        <x-heroicon-o-check-badge class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="badge-table success tabular-nums">{{ $ruangan->barang->sum('kondisi_baik') }} Baik</span>
                        <span class="badge-table warning tabular-nums">{{ $ruangan->barang->sum('kondisi_rusak_ringan') }} RR</span>
                        <span class="badge-table danger tabular-nums">{{ $ruangan->barang->sum('kondisi_rusak_berat') }} RB</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Koordinator Ruangan -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Koordinator Ruangan</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center text-[#120F8B]">
                        <x-heroicon-o-user-group class="w-4 h-4" />
                    </span>
                </div>
                <div>
                    @if ($ruangan->koordinator->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($ruangan->koordinator as $k)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F7F8F9] border border-[#DEE2E7] text-xs font-semibold text-[#181B21]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#120F8B] shrink-0"></span>
                                    <span>{{ $k->nama }}</span>
                                </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-xs text-[#495465] italic">Belum ada koordinator ditetapkan</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section Title -->
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-[#181B21] tracking-tight">Daftar Barang di Ruangan Ini</h2>
                <p class="text-xs text-[#495465]">Seluruh inventaris sarana dan prasarana yang ditempatkan pada {{ $ruangan->nama_ruang }}</p>
            </div>
        </div>

        <!-- Tabel Barang di Ruangan -->
        <div class="table-card-spark">
            <div class="overflow-x-auto">
                <table class="table-spark-custom">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center w-12">No</th>
                            <th scope="col" class="text-left">Barang & Spesifikasi</th>
                            <th scope="col" class="text-center">Jumlah</th>
                            <th scope="col" class="text-left">Kondisi Unit</th>
                            <th scope="col" class="text-right">Harga Perolehan</th>
                            <th scope="col" class="text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ruangan->barang as $b)
                            <tr>
                                <td class="text-center text-[#495465] text-xs font-semibold whitespace-nowrap tabular-nums">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="whitespace-normal min-w-[200px] max-w-[300px]">
                                    <div class="min-w-0">
                                        <a href="{{ route('rekomendasi.show', $b->barang_id) }}"
                                            class="font-bold text-[#181B21] hover:text-[#120F8B] transition-colors text-xs sm:text-sm leading-snug break-words block"
                                            title="{{ $b->nama_barang }}">
                                            {{ $b->nama_barang }}
                                        </a>
                                        <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mt-0.5 text-xs text-[#495465]">
                                            @if ($b->kode_barang)
                                                <span class="font-mono text-xs text-[#495465] tabular-nums">
                                                    {{ $b->kode_barang }}
                                                </span>
                                            @endif
                                            @if ($b->nup)
                                                <span class="text-xs text-[#495465] tabular-nums">{{ $b->kode_barang ? '· ' : '' }}NUP: {{ $b->nup }}</span>
                                            @endif
                                            @if ($b->merek_tipe && !str_contains(strtolower($b->nama_barang), strtolower($b->merek_tipe)))
                                                <span class="text-[#495465]">{{ ($b->kode_barang || $b->nup) ? '· ' : '' }}{{ $b->merek_tipe }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center whitespace-nowrap tabular-nums">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] text-xs font-bold text-[#181B21] tabular-nums">
                                        {{ $b->jumlah }} {{ $b->satuan }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($b->kondisi_baik > 0)
                                            <span class="badge-table success tabular-nums">{{ $b->kondisi_baik }} Baik</span>
                                        @endif
                                        @if ($b->kondisi_rusak_ringan > 0)
                                            <span class="badge-table warning tabular-nums">{{ $b->kondisi_rusak_ringan }} RR</span>
                                        @endif
                                        @if ($b->kondisi_rusak_berat > 0)
                                            <span class="badge-table danger tabular-nums">{{ $b->kondisi_rusak_berat }} RB</span>
                                        @endif
                                        @if ($b->kondisi_baik == 0 && $b->kondisi_rusak_ringan == 0 && $b->kondisi_rusak_berat == 0)
                                            <span class="text-xs text-[#495465]">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-right whitespace-nowrap tabular-nums">
                                    <div class="font-bold text-xs text-[#181B21] tabular-nums">
                                        Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                                    </div>
                                    @if ($b->total_harga > 0 && $b->tahun_perolehan)
                                        <div class="text-xs font-semibold tabular-nums {{ $b->nilai_buku <= 0 ? 'text-[#495465]' : 'text-emerald-700' }}">
                                            Buku: Rp {{ number_format($b->nilai_buku, 0, ',', '.') }}
                                        </div>
                                    @elseif ($b->harga_satuan > 0 && $b->jumlah > 1)
                                        <div class="text-xs text-[#495465] tabular-nums">
                                            @ Rp {{ number_format($b->harga_satuan, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Detail Button -->
                                        <a href="{{ route('rekomendasi.show', $b->barang_id) }}"
                                            class="table-btn-action"
                                            aria-label="Lihat detail {{ $b->nama_barang }}"
                                            title="Detail Barang">
                                            <x-heroicon-o-eye class="w-4 h-4" />
                                        </a>

                                        @if ($bolehKelola)
                                            <!-- Edit Button -->
                                            <button type="button"
                                                class="table-btn-action edit"
                                                aria-label="Edit {{ $b->nama_barang }}"
                                                title="Edit Barang"
                                                @click="modalOpen = true; editBarang = {{ Illuminate\Support\Js::from($b) }}">
                                                <x-heroicon-o-pencil class="w-4 h-4" />
                                            </button>

                                            <!-- Delete Button -->
                                            <x-ui.confirm-delete-form action="{{ route('barang.destroy', $b) }}"
                                                title="Hapus Barang"
                                                ariaLabel="Hapus {{ $b->nama_barang }}"
                                                message="Barang '{{ $b->nama_barang }}' akan dihapus permanen dari ruangan ini."
                                                buttonClass="table-btn-action delete">
                                                <x-heroicon-o-trash class="w-4 h-4" />
                                            </x-ui.confirm-delete-form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-4 text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-3">
                                        <x-heroicon-o-archive-box-x-mark class="w-6 h-6" />
                                    </div>
                                    <p class="text-sm font-semibold text-[#181B21]">Belum ada barang di ruangan ini</p>
                                    <p class="text-xs text-[#495465] mt-1">
                                        @if ($bolehKelola)
                                            Klik tombol "Tambah Barang" di atas untuk mendaftarkan aset baru ke ruangan ini.
                                        @else
                                            Belum ada aset sarana dan prasarana yang tercatat pada ruangan ini.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah / Edit Barang di Ruangan --}}
        @if ($bolehKelola)
            <x-ui.modal open="modalOpen"
                titleExpr="editBarang ? 'Edit Barang' : 'Tambah Barang di Ruangan Ini'"
                :subtitle="'Penempatan inventaris pada ruangan ' . $ruangan->nama_ruang"
                maxWidth="lg">
                <form method="POST"
                    :action="editBarang ? `/barang/${editBarang.barang_id}` : `/ruangan/{{ $ruangan->ruangan_id }}/barang`">
                    @csrf
                    <input type="hidden" name="_modal" :value="editBarang ? 'edit' : 'tambah'">
                    <input type="hidden" name="_edit_id" :value="editBarang?.barang_id ?? ''">
                    <template x-if="editBarang"><input type="hidden" name="_method" value="PUT"></template>

                    <div class="space-y-4">
                        <x-ui.input label="Nama Barang" name="nama_barang" x-bind:value="editBarang ? (editBarang.nama_barang ?? '') : (fallback.nama_barang ?? '')" required placeholder="Nama lengkap inventaris" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.input label="Kode Barang" name="kode_barang" x-bind:value="editBarang ? (editBarang.kode_barang ?? '') : (fallback.kode_barang ?? '')" placeholder="Contoh: 3.05.01.04.001" />
                            <x-ui.input label="NUP" name="nup" x-bind:value="editBarang ? (editBarang.nup ?? '') : (fallback.nup ?? '')" placeholder="Nomor Urut Pendaftaran" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.input label="Merek / Tipe" name="merek_tipe" x-bind:value="editBarang ? (editBarang.merek_tipe ?? '') : (fallback.merek_tipe ?? '')" placeholder="Contoh: Acer / Daikin 1PK" />
                            <x-ui.select label="Kategori / Jenis" name="jenis_id"
                                x-bind:value="editBarang ? (editBarang.jenis_id ?? '') : formJenisId"
                                x-on:change="if (editBarang) editBarang.jenis_id = $event.target.value; else formJenisId = $event.target.value">
                                <option value="">- Pilih Kategori -</option>
                                @foreach ($jenisList as $j)
                                    <option value="{{ $j->jenis_id }}">{{ $j->nama_jenis }}</option>
                                @endforeach
                            </x-ui.select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.select label="Tahun Perolehan" name="tahun_perolehan"
                                x-bind:value="editBarang ? (editBarang.tahun_perolehan ?? '') : (fallback.tahun_perolehan ?? '')">
                                <option value="">- Pilih Tahun -</option>
                                @for ($y = date('Y'); $y >= 1990; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </x-ui.select>
                            <div>
                                <x-ui.input label="Masa Manfaat Khusus (Thn)" type="number" name="masa_manfaat" min="1" max="50"
                                    x-bind:value="editBarang ? (editBarang.masa_manfaat ?? '') : (fallback.masa_manfaat ?? '')"
                                    x-bind:placeholder="'Otomatis: ' + (jenisMasaPakaiMap[editBarang ? editBarang.jenis_id : formJenisId] ?? 5) + ' thn'" />
                                <p class="text-xs text-[#495465] mt-1">Kosongkan agar otomatis ikut kategori/default (5 thn).</p>
                            </div>
                        </div>

                        <!-- Kondisi & Unit Group -->
                        <div class="border border-[#DEE2E7] rounded-2xl p-4 bg-[#F7F8F9]">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-[#181B21]">Kondisi & Jumlah Unit</span>
                                <span class="text-xs bg-[#0A0E2E] text-white px-2.5 py-0.5 rounded-full font-bold tabular-nums">
                                    Total: <span x-text="(parseInt(editBarang ? editBarang.kondisi_baik : formBaik)||0) + (parseInt(editBarang ? editBarang.kondisi_rusak_ringan : formRR)||0) + (parseInt(editBarang ? editBarang.kondisi_rusak_berat : formRB)||0)"></span> Unit
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label for="ruang_kondisi_baik" class="text-xs font-semibold text-emerald-700 block mb-1.5">Baik</label>
                                    <input type="number" id="ruang_kondisi_baik" name="kondisi_baik" min="0"
                                        x-bind:value="editBarang ? editBarang.kondisi_baik : formBaik"
                                        x-on:input="if (editBarang) editBarang.kondisi_baik = $event.target.value; else formBaik = $event.target.value"
                                        required
                                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                                </div>
                                <div>
                                    <label for="ruang_kondisi_rr" class="text-xs font-semibold text-amber-700 block mb-1.5">Rusak Ringan</label>
                                    <input type="number" id="ruang_kondisi_rr" name="kondisi_rusak_ringan" min="0"
                                        x-bind:value="editBarang ? editBarang.kondisi_rusak_ringan : formRR"
                                        x-on:input="if (editBarang) editBarang.kondisi_rusak_ringan = $event.target.value; else formRR = $event.target.value"
                                        required
                                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                                </div>
                                <div>
                                    <label for="ruang_kondisi_rb" class="text-xs font-semibold text-rose-700 block mb-1.5">Rusak Berat</label>
                                    <input type="number" id="ruang_kondisi_rb" name="kondisi_rusak_berat" min="0"
                                        x-bind:value="editBarang ? editBarang.kondisi_rusak_berat : formRB"
                                        x-on:input="if (editBarang) editBarang.kondisi_rusak_berat = $event.target.value; else formRB = $event.target.value"
                                        required
                                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm tabular-nums bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-semibold" />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.input label="Satuan" name="satuan" x-bind:value="editBarang ? (editBarang.satuan ?? '') : (fallback.satuan ?? '')" placeholder="unit / buah / set" />
                            <x-ui.input label="Harga Satuan (Rp)" type="number" name="harga_satuan"
                                x-bind:value="editBarang ? (editBarang.harga_satuan ?? 0) : (fallback.harga_satuan ?? 0)" required />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-ui.input label="Sumber Dana" name="sumber_dana" x-bind:value="editBarang ? (editBarang.sumber_dana ?? '') : (fallback.sumber_dana ?? '')" placeholder="BOPTN / RKAT / Hibah" />
                            <x-ui.input label="Jadwal Servis (bulan)" type="number" name="interval_pemeliharaan_bulan"
                                x-bind:value="editBarang ? (editBarang.interval_pemeliharaan_bulan ?? '') : (fallback.interval_pemeliharaan_bulan ?? '')" placeholder="Contoh AC = 3" />
                        </div>

                        <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2"
                            x-bind:value="editBarang ? (editBarang.keterangan ?? '') : (fallback.keterangan ?? '')"
                            placeholder="Catatan khusus atau spesifikasi barang…" />
                    </div>

                    <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                        <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan Barang</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @endif
    </div>
</x-layouts.app>