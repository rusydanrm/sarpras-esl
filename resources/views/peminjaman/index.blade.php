@php
    $modalTarget = old('_modal');
    $bolehAjukan = auth()->user()->role !== 'pimpinan';
@endphp
<x-layouts.app title="Peminjaman">
    <div x-data="{
        modalOpen: {{ $errors->any() && $modalTarget === 'ajukan' ? 'true' : 'false' }},
        detailOpen: false,
        tolakModalOpen: {{ $errors->any() && $modalTarget === 'tolak' ? 'true' : 'false' }},
        tolakPeminjamanId: {{ Illuminate\Support\Js::from($modalTarget === 'tolak' ? old('_tolak_id') : null) }},
        selectedPeminjaman: null,
        jenis: {{ Illuminate\Support\Js::from($modalTarget === 'ajukan' ? old('jenis_peminjaman', 'Ruangan') : 'Ruangan') }},
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('peminjaman.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectStatus').value = '';
            document.getElementById('selectJenis').value = '';
            this.terapkanFilter();
        },
        bukaDetail(data) {
            this.selectedPeminjaman = data;
            this.detailOpen = true;
        },
        bukaTolakModal(id) {
            this.tolakPeminjamanId = id;
            this.tolakModalOpen = true;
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
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Peminjaman Ruangan & Barang</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#495465] shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Total: <strong class="text-[#181B21] font-bold tabular-nums">{{ $totalSemua }}</strong> Peminjaman</span>
                </div>
                @if ($bolehAjukan)
                    <x-ui.button type="button" variant="primary" @click="modalOpen = true">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Ajukan Peminjaman</span>
                    </x-ui.button>
                @endif
            </div>
        </div>

        <!-- Success & Error Alerts -->
        @if (session('success'))
            <div role="status" class="mb-5 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">{{ session('success') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3 text-sm text-red-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center text-red-700 shrink-0 mt-0.5">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
                <div class="flex-1">
                    <h4 class="font-bold mb-1">Terdapat beberapa kesalahan:</h4>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Filter Toolbar -->
        <div class="bg-white rounded-2xl border border-[#DEE2E7] p-3.5 sm:p-4 mb-5 shadow-sm">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center gap-3">
                <!-- Search Box -->
                <div class="relative sm:col-span-2 lg:flex-1 lg:min-w-[240px]">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-[#495465] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="cari" id="inputCari" value="{{ request('cari') }}"
                        placeholder="Cari objek, nama peminjam, keperluan..."
                        aria-label="Cari objek, nama peminjam, atau keperluan"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-10 pr-4 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium" />
                </div>

                <!-- Dropdown Status -->
                <div class="w-full lg:w-52">
                    <select name="status" id="selectStatus" aria-label="Filter status peminjaman" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer tabular-nums">
                        <option value="">Semua Status ({{ $totalSemua }})</option>
                        @foreach (['Diajukan', 'Disetujui', 'Dikembalikan', 'Ditolak'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>
                                {{ $st }} ({{ $statusCounts[$st] ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Jenis -->
                <div class="w-full lg:w-52">
                    <select name="jenis" id="selectJenis" aria-label="Filter jenis peminjaman" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer">
                        <option value="">Semua Jenis Peminjaman</option>
                        <option value="Ruangan" @selected(request('jenis') === 'Ruangan')>Ruangan</option>
                        <option value="Barang" @selected(request('jenis') === 'Barang')>Barang</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:w-auto">
                    <x-ui.button type="button" variant="outline" @click="resetFilter()" aria-label="Reset filter" class="w-full lg:w-auto min-h-[42px]">
                        <x-heroicon-o-arrow-path class="w-4 h-4" />
                        <span>Reset Filter</span>
                    </x-ui.button>
                </div>
            </form>
        </div>

        <!-- Tabel Container (AJAX Target) -->
        <div id="tabelWrapper" @click="handleTableClick($event)">
            @include('peminjaman._table', ['peminjaman' => $peminjaman])
        </div>

        {{-- Modal Ajukan Peminjaman --}}
        @if ($bolehAjukan)
        <x-ui.modal open="modalOpen" title="Ajukan Peminjaman" subtitle="Pilih fasilitas ruangan atau barang beserta jadwal pemakaian" maxWidth="lg">
            <form method="POST" action="{{ route('peminjaman.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="ajukan">
                <div class="space-y-4">
                    <x-ui.select label="Jenis Peminjaman" name="jenis_peminjaman" x-model="jenis" required>
                        <option value="Ruangan">Ruangan (Ruang Sidang, Kelas, Lab)</option>
                        <option value="Barang">Barang (Proyektor, Kamera, Mic, dll)</option>
                    </x-ui.select>

                    <div x-show="jenis === 'Ruangan'" x-cloak x-transition>
                        <x-ui.select label="Pilih Ruangan" name="ruangan_id">
                            <option value="">- Pilih Ruangan yang Tersedia -</option>
                            @foreach ($ruanganList as $r)
                                <option value="{{ $r->ruangan_id }}" @selected($modalTarget === 'ajukan' && old('ruangan_id') == $r->ruangan_id)>{{ $r->nama_ruang }} ({{ $r->gedung?->nama_gedung ?? '-' }})</option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div x-show="jenis === 'Barang'" x-cloak x-transition>
                        <x-ui.select label="Pilih Barang" name="barang_id">
                            <option value="">- Pilih Barang yang Tersedia -</option>
                            @foreach ($barangList as $b)
                                <option value="{{ $b->barang_id }}" @selected($modalTarget === 'ajukan' && old('barang_id') == $b->barang_id)>
                                    {{ $b->nama_barang }} ({{ $b->ruangan?->nama_ruang ?? 'Tanpa Ruangan' }}) - {{ $b->kode_barang ?? '-' }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-ui.input label="Waktu Mulai" type="datetime-local" name="tanggal_mulai" value="{{ $modalTarget === 'ajukan' ? old('tanggal_mulai') : '' }}" required />
                        <x-ui.input label="Waktu Selesai" type="datetime-local" name="tanggal_selesai" value="{{ $modalTarget === 'ajukan' ? old('tanggal_selesai') : '' }}" required />
                    </div>

                    <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl text-xs text-[#495465] flex items-center gap-2">
                        <x-heroicon-o-information-circle class="w-4 h-4 text-[#120F8B] shrink-0" />
                        <span>Sistem otomatis memeriksa bentrok jadwal dengan peminjaman lain yang sudah disetujui.</span>
                    </div>

                    <x-ui.textarea label="Keperluan / Agenda Peminjaman" name="keterangan" rows="3" required
                        placeholder="Jelaskan agenda pemakaian, penanggung jawab acara, atau rincian kegiatan...">{{ $modalTarget === 'ajukan' ? old('keterangan') : '' }}</x-ui.textarea>
                </div>

                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Ajukan Peminjaman</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
        @endif

        {{-- Modal Detail Peminjaman --}}
        <x-ui.modal open="detailOpen" title="Detail Peminjaman" maxWidth="lg">
            <template x-if="selectedPeminjaman">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-[#DEE2E7]">
                        <span class="text-xs font-semibold text-[#495465] tabular-nums">
                            ID Booking: <strong class="text-[#181B21]">#PMJ-<span x-text="selectedPeminjaman.peminjaman_id"></span></strong>
                        </span>
                        <span class="badge-table"
                            :class="{
                                'success': selectedPeminjaman.status === 'Disetujui',
                                'danger': selectedPeminjaman.status === 'Ditolak',
                                'accent': selectedPeminjaman.status === 'Dikembalikan',
                                'warning': selectedPeminjaman.status === 'Diajukan'
                            }"
                            x-text="selectedPeminjaman.status">
                        </span>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                                <span class="text-[#495465] block text-xs mb-0.5">Jenis Fasilitas</span>
                                <strong class="text-[#181B21] font-bold text-sm" x-text="selectedPeminjaman.jenis_peminjaman"></strong>
                            </div>
                            <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                                <span class="text-[#495465] block text-xs mb-0.5">Pemohon Peminjaman</span>
                                <strong class="text-[#181B21] font-bold text-sm" x-text="selectedPeminjaman.peminjam?.nama ?? '-'"></strong>
                            </div>
                        </div>

                        <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                            <span class="text-[#495465] block text-xs mb-0.5">Objek yang Dipinjam</span>
                            <div class="font-bold text-sm text-[#181B21]" x-text="selectedPeminjaman.nama_objek"></div>
                        </div>

                        <div class="p-3.5 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                            <span class="text-[#495465] block text-xs mb-2 font-semibold">Rentang Waktu Pemakaian</span>
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs font-bold text-[#181B21] tabular-nums">
                                <div>
                                    <span class="text-[#495465] text-xs block font-normal">Mulai</span>
                                    <span x-text="selectedPeminjaman.tanggal_mulai_teks ?? selectedPeminjaman.tanggal_mulai"></span>
                                </div>
                                <span class="hidden sm:inline text-[#495465]" aria-hidden="true">→</span>
                                <div class="sm:text-right border-t sm:border-t-0 border-[#DEE2E7] pt-2 sm:pt-0">
                                    <span class="text-[#495465] text-xs block font-normal">Selesai</span>
                                    <span x-text="selectedPeminjaman.tanggal_selesai_teks ?? selectedPeminjaman.tanggal_selesai"></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                            <span class="text-[#495465] block text-xs mb-1 font-semibold">Keperluan / Keterangan</span>
                            <p class="text-[#181B21] text-sm leading-relaxed whitespace-pre-line" x-text="selectedPeminjaman.keterangan"></p>
                        </div>
                    </div>

                    <div class="flex justify-end mt-6 pt-4 border-t border-[#DEE2E7]">
                        <x-ui.button type="button" variant="outline" @click="detailOpen = false">Tutup</x-ui.button>
                    </div>
                </div>
            </template>
        </x-ui.modal>

        {{-- Modal Tolak Peminjaman --}}
        <x-ui.modal open="tolakModalOpen" title="Tolak Peminjaman" subtitle="Berikan alasan penolakan permohonan" maxWidth="sm">
            <form method="POST" :action="'/peminjaman/' + tolakPeminjamanId + '/tolak'">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_modal" value="tolak">
                <input type="hidden" name="_tolak_id" :value="tolakPeminjamanId ?? ''">
                <div class="mb-4">
                    <x-ui.textarea label="Alasan Penolakan" name="keterangan" rows="3" required
                        placeholder="Tuliskan alasan permohonan peminjaman ditolak (misal bentrok agenda internal)...">{{ $modalTarget === 'tolak' ? old('keterangan') : '' }}</x-ui.textarea>
                </div>
                <div class="flex justify-end gap-2.5 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" size="sm" @click="tolakModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="danger" size="sm">Ya, Tolak Peminjaman</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>