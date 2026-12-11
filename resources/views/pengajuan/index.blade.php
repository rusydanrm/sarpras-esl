@php
    $modalTarget = old('_modal');
    $bolehAjukan = auth()->user()->role !== 'pimpinan';
@endphp
<x-layouts.app title="Pengajuan Sarpras">
    <div x-data="{
        modalOpen: {{ $errors->any() && $modalTarget === 'ajukan' ? 'true' : 'false' }},
        detailOpen: false,
        tolakModalOpen: {{ $errors->any() && $modalTarget === 'tolak' ? 'true' : 'false' }},
        tolakPengajuanId: {{ Illuminate\Support\Js::from($modalTarget === 'tolak' ? old('_tolak_id') : null) }},
        selectedPengajuan: null,
        jenis: {{ Illuminate\Support\Js::from($modalTarget === 'ajukan' ? old('jenis_pengajuan', '') : '') }},
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('pengajuan.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('selectStatus').value = '';
            document.getElementById('selectJenis').value = '';
            this.terapkanFilter();
        },
        bukaDetail(data) {
            this.selectedPengajuan = data;
            this.detailOpen = true;
        },
        bukaTolakModal(id) {
            this.tolakPengajuanId = id;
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
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Pengajuan Sarana & Prasarana</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#495465] shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Total: <strong class="text-[#181B21] font-bold tabular-nums">{{ $totalSemua }}</strong> Pengajuan</span>
                </div>
                @if ($bolehAjukan)
                    <x-ui.button type="button" variant="primary" @click="modalOpen = true">
                        <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                        <span>Ajukan Baru</span>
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
                <!-- Filter Status -->
                <div class="w-full lg:w-56">
                    <select name="status" id="selectStatus" aria-label="Filter status pengajuan" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer tabular-nums">
                        <option value="">Semua Status ({{ $totalSemua }})</option>
                        @foreach (['Diajukan', 'Diverifikasi', 'Disetujui', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>
                                {{ $st }} ({{ $statusCounts[$st] ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Jenis Pengajuan -->
                <div class="w-full lg:w-60">
                    <select name="jenis" id="selectJenis" aria-label="Filter jenis pengajuan" x-on:change="terapkanFilter()"
                        class="w-full px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm bg-white border border-[#DEE2E7] rounded-xl text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors font-medium cursor-pointer">
                        <option value="">Semua Jenis Pengajuan</option>
                        @foreach (['Pengadaan', 'Perbaikan', 'Pemeliharaan', 'Penggantian'] as $j)
                            <option value="{{ $j }}" @selected(request('jenis') == $j)>{{ $j }}</option>
                        @endforeach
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
            @include('pengajuan._table', ['pengajuan' => $pengajuan])
        </div>

        {{-- Modal Ajukan Baru --}}
        @if ($bolehAjukan)
        <x-ui.modal open="modalOpen" title="Buat Pengajuan Baru" subtitle="Isi rincian permohonan sarana atau prasarana" maxWidth="lg">
            <form method="POST" action="{{ route('pengajuan.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="ajukan">
                <div class="space-y-4">
                    <x-ui.select label="Jenis Pengajuan" name="jenis_pengajuan" x-model="jenis" required>
                        <option value="">- Pilih Jenis Pengajuan -</option>
                        <option value="Pengadaan">Pengadaan (Permohonan Aset Baru)</option>
                        <option value="Perbaikan">Perbaikan (Servis Kerusakan)</option>
                        <option value="Pemeliharaan">Pemeliharaan Rutin</option>
                        <option value="Penggantian">Penggantian Aset Rusak Berat</option>
                    </x-ui.select>

                    <div x-show="['Perbaikan','Pemeliharaan','Penggantian'].includes(jenis)" x-cloak x-transition>
                        <x-ui.select label="Barang Terkait" name="barang_id">
                            <option value="">- Pilih Barang yang Diajukan -</option>
                            @foreach ($barangList as $b)
                                <option value="{{ $b->barang_id }}" @selected($modalTarget === 'ajukan' && old('barang_id') == $b->barang_id)>
                                    {{ $b->nama_barang }} ({{ $b->ruangan?->nama_ruang ?? 'Tanpa Ruangan' }}) - {{ $b->kode_barang ?? 'No Code' }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <x-ui.textarea label="Deskripsi / Rincian Kebutuhan" name="deskripsi" rows="4" required
                        placeholder="Jelaskan secara detail spesifikasi kebutuhan pengadaan, gejala kerusakan barang, atau alasan permohonan...">{{ $modalTarget === 'ajukan' ? old('deskripsi') : '' }}</x-ui.textarea>
                </div>

                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Kirim Pengajuan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
        @endif

        {{-- Modal Detail Pengajuan & Riwayat Alur --}}
        <x-ui.modal open="detailOpen" title="Detail Pengajuan" maxWidth="lg">
            <template x-if="selectedPengajuan">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-[#DEE2E7]">
                        <span class="text-xs font-semibold text-[#495465] tabular-nums">
                            ID Pengajuan: <strong class="text-[#181B21]">#PGJ-<span x-text="selectedPengajuan.pengajuan_id"></span></strong>
                        </span>
                        <span class="badge-table"
                            :class="{
                                'success': ['Selesai', 'Disetujui'].includes(selectedPengajuan.status),
                                'danger': selectedPengajuan.status === 'Ditolak',
                                'accent': selectedPengajuan.status === 'Diverifikasi',
                                'warning': ['Diajukan', 'Diproses'].includes(selectedPengajuan.status)
                            }"
                            x-text="selectedPengajuan.status">
                        </span>
                    </div>

                    <!-- Workflow Timeline Stepper -->
                    <div class="mb-4">
                        <span class="text-xs font-bold text-[#495465] uppercase tracking-wider block mb-2.5">Status Alur Verifikasi</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2.5 rounded-xl transition-colors tabular-nums"
                                :class="['Diajukan', 'Diverifikasi', 'Disetujui', 'Diproses', 'Selesai'].includes(selectedPengajuan.status) ? 'bg-[#120F8B] text-white font-bold' : 'bg-[#F7F8F9] border border-[#DEE2E7] text-[#495465] font-medium'">
                                1. Diajukan
                            </div>
                            <div class="p-2.5 rounded-xl transition-colors tabular-nums"
                                :class="['Diverifikasi', 'Disetujui', 'Diproses', 'Selesai'].includes(selectedPengajuan.status) ? 'bg-[#120F8B] text-white font-bold' : (selectedPengajuan.status === 'Ditolak' ? 'bg-red-50 text-red-700 border border-red-200 font-semibold' : 'bg-[#F7F8F9] border border-[#DEE2E7] text-[#495465] font-medium')">
                                2. Diverifikasi
                            </div>
                            <div class="p-2.5 rounded-xl transition-colors tabular-nums"
                                :class="['Disetujui', 'Diproses', 'Selesai'].includes(selectedPengajuan.status) ? 'bg-emerald-600 text-white font-bold' : (selectedPengajuan.status === 'Ditolak' ? 'bg-red-600 text-white font-bold' : 'bg-[#F7F8F9] border border-[#DEE2E7] text-[#495465] font-medium')">
                                <span x-text="selectedPengajuan.status === 'Ditolak' ? 'Ditolak' : '3. Disetujui'"></span>
                            </div>
                            <div class="p-2.5 rounded-xl transition-colors tabular-nums"
                                :class="selectedPengajuan.status === 'Selesai' ? 'bg-emerald-600 text-white font-bold' : (selectedPengajuan.status === 'Diproses' ? 'bg-[#ffa916] text-[#0A0E2E] font-bold' : 'bg-[#F7F8F9] border border-[#DEE2E7] text-[#495465] font-medium')">
                                <span x-text="selectedPengajuan.status === 'Diproses' ? 'Diproses' : '4. Selesai'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Fields -->
                    <div class="space-y-3 text-xs border-t border-[#DEE2E7] pt-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                                <span class="text-[#495465] block text-xs mb-0.5">Pemohon</span>
                                <strong class="text-[#181B21] font-bold text-sm" x-text="selectedPengajuan.pemohon?.nama ?? '-'"></strong>
                            </div>
                            <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                                <span class="text-[#495465] block text-xs mb-0.5">Jenis Pengajuan</span>
                                <strong class="text-[#181B21] font-bold text-sm" x-text="selectedPengajuan.jenis_pengajuan"></strong>
                            </div>
                        </div>

                        <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                            <span class="text-[#495465] block text-xs mb-0.5">Objek yang Diajukan</span>
                            <div class="font-bold text-sm text-[#181B21]" x-text="selectedPengajuan.barang?.nama_barang ?? selectedPengajuan.ruangan?.nama_ruang ?? 'Pengadaan Baru'"></div>
                        </div>

                        <div class="p-3 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl">
                            <span class="text-[#495465] block text-xs mb-1 font-semibold">Deskripsi Permohonan</span>
                            <p class="text-[#181B21] leading-relaxed whitespace-pre-line text-sm" x-text="selectedPengajuan.deskripsi"></p>
                        </div>

                        <template x-if="selectedPengajuan.catatan_verifikasi">
                            <div class="p-3 rounded-xl border"
                                :class="selectedPengajuan.status === 'Ditolak' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-amber-50 border-amber-200 text-amber-900'">
                                <span class="block text-xs font-bold mb-1">Catatan Verifikasi / Penolakan Pimpinan:</span>
                                <p class="text-xs leading-relaxed" x-text="selectedPengajuan.catatan_verifikasi"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-end mt-6 pt-4 border-t border-[#DEE2E7]">
                        <x-ui.button type="button" variant="outline" @click="detailOpen = false">Tutup</x-ui.button>
                    </div>
                </div>
            </template>
        </x-ui.modal>

        {{-- Modal Tolak Pengajuan --}}
        <x-ui.modal open="tolakModalOpen" title="Tolak Pengajuan" subtitle="Berikan alasan penolakan kepada pemohon" maxWidth="sm">
            <form method="POST" :action="'/pengajuan/' + tolakPengajuanId + '/tolak'">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_modal" value="tolak">
                <input type="hidden" name="_tolak_id" :value="tolakPengajuanId ?? ''">
                <div class="mb-4">
                    <x-ui.textarea label="Alasan Penolakan" name="catatan_verifikasi" rows="3" required
                        placeholder="Tuliskan alasan pengajuan ini tidak dapat disetujui...">{{ $modalTarget === 'tolak' ? old('catatan_verifikasi') : '' }}</x-ui.textarea>
                </div>
                <div class="flex justify-end gap-2.5 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" size="sm" @click="tolakModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="danger" size="sm">Ya, Tolak Pengajuan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>