@php
    $modalTarget = old('_modal');
    $isServisOld = $errors->any() && ($modalTarget === 'catat_servis' || (!$modalTarget && $errors->hasAny(['tanggal_servis', 'jenis_servis', 'biaya'])));
    $isEditOld = $errors->any() && ($modalTarget === 'edit_kendaraan' || (!$modalTarget && $errors->hasAny(['nama_kendaraan', 'plat_nomor', 'jenis_kendaraan', 'interval_servis_bulan'])));
@endphp
<x-layouts.app :title="$kendaraan->nama_kendaraan">
    <div x-data="{
        servisModalOpen: {{ $isServisOld ? 'true' : 'false' }},
        editModalOpen: {{ $isEditOld ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($kendaraan) }}
    }">
        <!-- Breadcrumb Kembali ala Spark -->
        <div class="mb-4">
            <a href="{{ route('transportasi.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white border border-[#DEE2E7] text-xs font-semibold text-[#0A0E2E] hover:bg-[#F4F6F5] transition-colors shadow-sm">
                <x-heroicon-o-arrow-left class="w-3.5 h-3.5" />
                <span>Kembali ke Transportasi</span>
            </a>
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

        <!-- Hero Card Detail Kendaraan ala Spark Admin -->
        <div class="bg-white border border-[#DEE2E7] rounded-2xl p-5 sm:p-6 mb-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#495465] mb-1">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#ffa916]"></span>
                        <span>Departemen Ekonomi Sumberdaya dan Lingkungan (ESL)</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-extrabold text-[#0A0E2E] tracking-tight">{{ $kendaraan->nama_kendaraan }}</h1>
                        <span class="px-2.5 py-1 bg-[#0A0E2E] text-[#ffa916] font-mono text-xs font-bold rounded-lg shadow-sm">
                            {{ $kendaraan->plat_nomor }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-3 text-xs">
                        <span class="px-2.5 py-1 rounded-lg bg-[#F4F6F5] border border-[#DEE2E7] font-semibold text-[#0A0E2E]">
                            {{ $kendaraan->jenis_kendaraan }}
                        </span>

                        @if ($kendaraan->merek_tipe)
                            <span class="text-[#495465]">•</span>
                            <span class="text-[#0A0E2E] font-medium">{{ $kendaraan->merek_tipe }}</span>
                        @endif

                        <span class="text-[#495465]">•</span>
                        <!-- Status Operasional Badge -->
                        @if ($kendaraan->status === 'Tersedia')
                            <span class="badge-table success">
                                <span>Tersedia</span>
                            </span>
                        @elseif ($kendaraan->status === 'Digunakan')
                            <span class="badge-table warning">
                                <span>Digunakan</span>
                            </span>
                        @else
                            <span class="badge-table danger">
                                <span>Dalam Perawatan</span>
                            </span>
                        @endif

                        <!-- Kondisi Badge -->
                        <span class="text-[#495465]">•</span>
                        @if ($kendaraan->kondisi === 'Baik')
                            <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Kondisi: Baik
                            </span>
                        @elseif ($kendaraan->kondisi === 'Rusak Ringan')
                            <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Kondisi: Rusak Ringan
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Kondisi: Rusak Berat
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Action Button Group -->
                <div class="flex flex-wrap items-center gap-2.5">
                    @if (in_array(auth()->user()->role, ['admin', 'teknisi', 'dosen_tendik']))
                        <x-ui.button type="button" variant="primary" size="sm" @click="servisModalOpen = true">
                            <x-heroicon-o-wrench-screwdriver class="w-4 h-4 stroke-2" />
                            <span>Catat Servis</span>
                        </x-ui.button>
                    @endif

                    @if (auth()->user()->role === 'admin')
                        <x-ui.button type="button" variant="edit" size="sm" @click="editModalOpen = true">
                            <x-heroicon-o-pencil class="w-4 h-4 stroke-2" />
                            <span>Edit Kendaraan</span>
                        </x-ui.button>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2 Kolom Grid Layout ala Spark Admin -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-sm">

            <!-- Kolom Kiri: Informasi Teknis & Valuasi (7 col) -->
            <div class="lg:col-span-7 space-y-6">

                <!-- Card 1: Spesifikasi & Identitas Teknis -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-4 sm:p-5 border-b border-[#DEE2E7] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-information-circle class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Spesifikasi & Identitas Teknis</h2>
                        </div>
                    </div>
                    <div class="p-4 sm:p-5 text-xs divide-y divide-[#DEE2E7]">
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Model Kendaraan</span>
                            <span class="sm:col-span-3 text-[#0A0E2E]">{{ $kendaraan->model_kendaraan ?: '-' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Kode Barang & NUP</span>
                            <span class="sm:col-span-3 font-mono text-[#0A0E2E] tabular-nums">{{ $kendaraan->kode_barang ?: '-' }} / {{ $kendaraan->nup ?: '-' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Nomor Rangka Mesin</span>
                            <span class="sm:col-span-3 font-mono text-[#0A0E2E] break-all">{{ $kendaraan->no_rangka ?: '-' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Nomor Blok Mesin</span>
                            <span class="sm:col-span-3 font-mono text-[#0A0E2E] break-all">{{ $kendaraan->no_mesin ?: '-' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Penanggung Jawab / Driver</span>
                            <span class="sm:col-span-3 font-bold text-[#0A0E2E]">{{ $kendaraan->penanggung_jawab ?: 'Belum ditentukan' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Catatan Keterangan</span>
                            <span class="sm:col-span-3 text-[#495465]">{{ $kendaraan->keterangan ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Valuasi & Perolehan Aset -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-4 sm:p-5 border-b border-[#DEE2E7] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-banknotes class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Data Valuasi & Perolehan Aset</h2>
                        </div>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-4">
                            <div class="bg-[#F8FAF9] p-3.5 rounded-xl border border-[#DEE2E7]">
                                <div class="text-xs text-[#495465] font-medium">Tahun Perolehan</div>
                                <div class="text-base font-extrabold text-[#0A0E2E] mt-0.5 tabular-nums">{{ $kendaraan->tahun_perolehan ?: '-' }}</div>
                                @if ($kendaraan->usia_teks)
                                    <div class="text-xs text-rose-600 font-bold mt-0.5 tabular-nums">Umur: {{ $kendaraan->usia_teks }}</div>
                                @endif
                            </div>
                            <div class="bg-[#F8FAF9] p-3.5 rounded-xl border border-[#DEE2E7]">
                                <div class="text-xs text-[#495465] font-medium">Sumber Dana</div>
                                <div class="text-base font-extrabold text-[#0A0E2E] mt-0.5">{{ $kendaraan->sumber_dana ?: '-' }}</div>
                                <div class="text-xs text-[#495465] mt-0.5 tabular-nums">Masa: {{ $kendaraan->masa_manfaat ?: 7 }} Thn</div>
                            </div>
                            <div class="bg-[#F8FAF9] p-3.5 rounded-xl border border-[#DEE2E7]">
                                <div class="text-xs text-[#495465] font-medium">Harga Perolehan</div>
                                <div class="text-sm font-extrabold text-[#0A0E2E] mt-0.5 tabular-nums">
                                    Rp {{ number_format($kendaraan->harga_perolehan ?: 0, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-[#495465] mt-0.5">Nilai awal</div>
                            </div>
                            <div class="bg-[#F8FAF9] p-3.5 rounded-xl border border-[#DEE2E7]">
                                <div class="text-xs text-[#495465] font-medium">Nilai Buku Saat Ini</div>
                                <div class="text-sm font-extrabold text-emerald-700 mt-0.5 tabular-nums">
                                    Rp {{ number_format($kendaraan->nilai_buku ?: 0, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-[#495465] mt-0.5">Pasca penyusutan</div>
                            </div>
                        </div>

                        <div class="text-xs text-[#495465] bg-[#F4F6F5] p-3 rounded-xl border border-[#DEE2E7] flex flex-wrap items-center justify-between gap-2">
                            <span>Akumulasi Penyusutan Aset:</span>
                            <span class="font-bold text-[#0A0E2E] tabular-nums">Rp {{ number_format($kendaraan->akumulasi_penyusutan ?: 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Pajak STNK Tahunan -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-identification class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Status Pajak STNK Tahunan</h2>
                        </div>
                        @if ($kendaraan->status_pajak)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold
                                @if ($kendaraan->status_pajak['variant'] === 'danger') bg-rose-50 text-rose-700 border border-rose-200
                                @elseif ($kendaraan->status_pajak['variant'] === 'warning') bg-amber-50 text-amber-700 border border-amber-200
                                @else bg-emerald-50 text-emerald-700 border border-emerald-200 @endif">
                                {{ $kendaraan->status_pajak['badge'] }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 p-3.5 bg-[#F8FAF9] rounded-xl border border-[#DEE2E7] text-xs">
                        <div>
                            <span class="text-[#495465]">Jatuh Tempo Pajak:</span>
                            <span class="font-bold text-[#0A0E2E] ml-1 tabular-nums">
                                {{ $kendaraan->tanggal_pajak_stnk ? date('d/m/Y', strtotime($kendaraan->tanggal_pajak_stnk)) : 'Belum diatur' }}
                            </span>
                        </div>
                        @if ($kendaraan->stnk_countdown)
                            <div class="font-bold text-xs tabular-nums {{ str_contains($kendaraan->stnk_countdown, 'Lewat') ? 'text-rose-600' : 'text-emerald-700' }}">
                                {{ $kendaraan->stnk_countdown }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Foto Fisik, Servis & Riwayat (5 col) -->
            <div class="lg:col-span-5 space-y-6">

                <!-- Card Foto Kendaraan -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-4 sm:p-5 border-b border-[#DEE2E7] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-camera class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Foto Fisik Kendaraan</h2>
                        </div>
                    </div>
                    <div class="p-5 flex flex-col items-center justify-center bg-[#F8FAF9]/50 min-h-[220px]">
                        @if ($kendaraan->foto_url)
                            <img src="{{ asset($kendaraan->foto_url) }}" alt="{{ $kendaraan->nama_kendaraan }}"
                                width="320" height="180" loading="lazy"
                                class="max-h-60 w-auto rounded-xl object-contain border border-[#DEE2E7] shadow-sm" />
                        @else
                            <div class="flex flex-col items-center justify-center py-8 text-[#495465]">
                                <x-heroicon-o-truck class="w-14 h-14 mb-2 opacity-30 text-[#0A0E2E]" />
                                <span class="text-xs font-semibold text-[#0A0E2E]">Belum ada foto fisik</span>
                                @if (auth()->user()->role === 'admin')
                                    <button type="button" @click="editModalOpen = true" class="text-xs text-[#120F8B] hover:underline font-bold mt-1.5 cursor-pointer">
                                        + Unggah Foto Kendaraan
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Jadwal Servis Rutin -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-4 sm:p-5 border-b border-[#DEE2E7] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-calendar-days class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Jadwal Servis Berkala</h2>
                        </div>
                        @if ($kendaraan->status_servis['status'] === 'Aman')
                            <span class="badge-table success">
                                <span>{{ $kendaraan->status_servis['badge'] }}</span>
                            </span>
                        @elseif ($kendaraan->status_servis['status'] === 'Mendekati Servis')
                            <span class="badge-table warning">
                                <span>{{ $kendaraan->status_servis['badge'] }}</span>
                            </span>
                        @elseif ($kendaraan->status_servis['status'] === 'Jatuh Tempo')
                            <span class="badge-table danger">
                                <span>{{ $kendaraan->status_servis['badge'] }}</span>
                            </span>
                        @else
                            <span class="badge-table info">
                                <span>{{ $kendaraan->status_servis['badge'] }}</span>
                            </span>
                        @endif
                    </div>
                    <div class="p-4 sm:p-5 text-xs divide-y divide-[#DEE2E7]">
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Interval Servis</span>
                            <span class="sm:col-span-3 font-bold text-[#0A0E2E] tabular-nums">Setiap {{ $kendaraan->interval_servis_bulan ?: 6 }} Bulan</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Servis Terakhir</span>
                            <span class="sm:col-span-3 text-[#0A0E2E] tabular-nums">
                                {{ $kendaraan->tanggal_servis_terakhir ? date('d/m/Y', strtotime($kendaraan->tanggal_servis_terakhir)) : 'Belum pernah' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-1 sm:gap-2 py-2.5">
                            <span class="sm:col-span-2 text-[#495465] font-semibold">Status Servis</span>
                            <span class="sm:col-span-3 text-[#495465]">
                                {{ $kendaraan->status_servis['keterangan'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card Riwayat Servis & Perbaikan Bengkel -->
                <div class="bg-white border border-[#DEE2E7] rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-4 sm:p-5 border-b border-[#DEE2E7] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                                <x-heroicon-o-clipboard-document-list class="w-4 h-4" />
                            </div>
                            <h2 class="text-sm font-bold text-[#0A0E2E]">Riwayat Servis Bengkel</h2>
                        </div>
                    </div>
                    <div class="p-4">
                        @if ($kendaraan->servis && $kendaraan->servis->count() > 0)
                            <div class="overflow-x-auto max-h-72 overflow-y-auto">
                                <table class="w-full text-xs text-left">
                                    <thead class="sticky top-0 z-10 bg-[#F7F8F9] text-[#495465] text-xs font-bold uppercase tracking-wider border-b border-[#DEE2E7]">
                                        <tr>
                                            <th scope="col" class="px-3 py-2">Tgl</th>
                                            <th scope="col" class="px-3 py-2">Tindakan / Bengkel</th>
                                            <th scope="col" class="px-3 py-2 text-right">Biaya (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#DEE2E7] text-xs">
                                        @foreach ($kendaraan->servis as $s)
                                            <tr class="hover:bg-[#F4F6F5]/50 transition-colors">
                                                <td class="px-3 py-2.5 text-[#495465] whitespace-nowrap align-top font-medium tabular-nums">
                                                    {{ $s->tanggal_servis ? $s->tanggal_servis->format('d/m/Y') : '-' }}
                                                </td>
                                                <td class="px-3 py-2.5">
                                                    <div class="font-bold text-[#0A0E2E]">{{ $s->jenis_servis ?: 'Servis' }}</div>
                                                    @if ($s->odometer_km)
                                                        <div class="text-xs text-[#495465] mt-0.5 tabular-nums">{{ number_format($s->odometer_km, 0, ',', '.') }} KM</div>
                                                    @endif
                                                    @if ($s->bengkel_pelaksana || $s->catatan)
                                                        <div class="text-xs text-[#495465] mt-0.5">
                                                            {{ $s->bengkel_pelaksana ?: $s->catatan }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2.5 text-right font-bold text-[#0A0E2E] whitespace-nowrap align-top tabular-nums">
                                                    {{ number_format($s->biaya ?: 0, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 pt-3 border-t border-[#DEE2E7] flex flex-wrap justify-between items-center gap-2 text-xs font-bold text-[#0A0E2E]">
                                <span class="text-[#495465]">Total Akumulasi Biaya:</span>
                                <span class="text-sm text-[#0A0E2E] font-extrabold tabular-nums">Rp {{ number_format($kendaraan->servis->sum('biaya'), 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="py-10 text-center text-[#495465] text-xs">
                                <div class="w-10 h-10 rounded-xl bg-[#F4F6F5] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-2">
                                    <x-heroicon-o-wrench class="w-5 h-5 opacity-40" />
                                </div>
                                <p class="font-semibold text-[#0A0E2E]">Belum ada riwayat servis tercatat</p>
                                <p class="text-xs text-[#495465] mt-0.5">Gunakan tombol "Catat Servis" di atas untuk mencatat servis bengkel.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal Catat Servis -->
        <x-ui.modal open="servisModalOpen" title="Catat Servis Kendaraan" :subtitle="$kendaraan->nama_kendaraan . ' (' . $kendaraan->plat_nomor . ')'" maxWidth="md" zIndex="z-[60]">
            <form method="POST" action="{{ route('transportasi.servis', $kendaraan->kendaraan_id) }}">
                @csrf
                <input type="hidden" name="_modal" value="catat_servis">
                <div class="space-y-3.5">
                    <div>
                        <x-ui.input type="date" label="Tanggal Servis" name="tanggal_servis"
                            value="{{ $isServisOld ? old('tanggal_servis', date('Y-m-d')) : date('Y-m-d') }}" required />
                    </div>

                    <div>
                        @php $valJenisServis = $isServisOld ? old('jenis_servis', 'Servis Rutin') : 'Servis Rutin'; @endphp
                        <x-ui.select label="Jenis Tindakan Servis" name="jenis_servis" required>
                            <option value="Servis Rutin" @selected($valJenisServis === 'Servis Rutin')>Servis Rutin Berkala</option>
                            <option value="Ganti Oli" @selected($valJenisServis === 'Ganti Oli')>Ganti Oli & Filter</option>
                            <option value="Perbaikan Mesin" @selected($valJenisServis === 'Perbaikan Mesin')>Perbaikan Mesin / Transmisi</option>
                            <option value="Ganti Ban/Aki" @selected($valJenisServis === 'Ganti Ban/Aki')>Ganti Ban / Aki</option>
                            <option value="Uji Emisi / KIR" @selected($valJenisServis === 'Uji Emisi / KIR')>Uji Emisi / KIR</option>
                            <option value="Lainnya" @selected($valJenisServis === 'Lainnya')>Lainnya</option>
                        </x-ui.select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <x-ui.input type="number" label="Kilometer (Odometer)" name="odometer_km"
                                value="{{ $isServisOld ? old('odometer_km') : '' }}" placeholder="Contoh: 45000" min="0" />
                        </div>
                        <div>
                            <x-ui.input type="number" label="Biaya Servis (Rp)" name="biaya"
                                value="{{ $isServisOld ? old('biaya') : '' }}" placeholder="0" min="0" />
                        </div>
                    </div>

                    <div>
                        <x-ui.input label="Bengkel Pelaksana" name="bengkel_pelaksana"
                            value="{{ $isServisOld ? old('bengkel_pelaksana') : '' }}" placeholder="Nama bengkel" />
                    </div>

                    <div>
                        <x-ui.textarea label="Catatan Pekerjaan / Suku Cadang" name="catatan" rows="2"
                            placeholder="Rincian perbaikan atau suku cadang diganti...">{{ $isServisOld ? old('catatan') : '' }}</x-ui.textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2.5 mt-5 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="servisModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Catatan Servis</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Modal Edit Kendaraan -->
        <x-ui.modal open="editModalOpen" title="Edit Data Kendaraan Dinas" maxWidth="2xl" zIndex="z-[60]">
            <form method="POST" enctype="multipart/form-data" action="{{ route('transportasi.update', $kendaraan->kendaraan_id) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit_kendaraan">

                <div class="space-y-5">
                    <!-- Section 1: Identitas Kendaraan -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0A0E2E] mb-3 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-[#0A0E2E] text-[#ffa916] inline-flex items-center justify-center text-xs">1</span>
                            <span>Identitas Kendaraan</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <x-ui.input label="Nama Kendaraan" name="nama_kendaraan"
                                     value="{{ $isEditOld ? old('nama_kendaraan') : $kendaraan->nama_kendaraan }}" required />
                            </div>

                            <div>
                                <x-ui.input label="Nomor Polisi (Plat)" name="plat_nomor"
                                    value="{{ $isEditOld ? old('plat_nomor') : $kendaraan->plat_nomor }}" required />
                            </div>

                            <div>
                                @php $valJenisKendaraan = $isEditOld ? old('jenis_kendaraan') : $kendaraan->jenis_kendaraan; @endphp
                                <x-ui.select label="Jenis Angkutan" name="jenis_kendaraan" required>
                                    <option value="Mobil" @selected($valJenisKendaraan === 'Mobil')>Mobil</option>
                                    <option value="Bus/Minibus" @selected($valJenisKendaraan === 'Bus/Minibus')>Minibus / Bus</option>
                                    <option value="Motor" @selected($valJenisKendaraan === 'Motor')>Motor</option>
                                    <option value="Lainnya" @selected($valJenisKendaraan === 'Lainnya')>Lainnya</option>
                                </x-ui.select>
                            </div>

                            <div>
                                <x-ui.input label="Kode Barang" name="kode_barang"
                                    value="{{ $isEditOld ? old('kode_barang') : $kendaraan->kode_barang }}" />
                            </div>

                            <div>
                                <x-ui.input label="NUP" name="nup"
                                    value="{{ $isEditOld ? old('nup') : $kendaraan->nup }}" />
                            </div>

                            <div>
                                <x-ui.input label="Model Kendaraan" name="model_kendaraan"
                                    value="{{ $isEditOld ? old('model_kendaraan') : $kendaraan->model_kendaraan }}" placeholder="Contoh: MPV, Sedan, Bebek" />
                            </div>

                            <div>
                                <x-ui.input label="Merek / Tipe / Spesifikasi" name="merek_tipe"
                                    value="{{ $isEditOld ? old('merek_tipe') : $kendaraan->merek_tipe }}" />
                            </div>

                            <div>
                                <x-ui.input label="No. Rangka" name="no_rangka"
                                    value="{{ $isEditOld ? old('no_rangka') : $kendaraan->no_rangka }}" />
                            </div>

                            <div>
                                <x-ui.input label="No. Mesin" name="no_mesin"
                                    value="{{ $isEditOld ? old('no_mesin') : $kendaraan->no_mesin }}" />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="foto_kendaraan_edit" class="block text-sm font-medium text-[#181B21] mb-1.5">Unggah / Ganti Foto Kendaraan</label>
                                <input id="foto_kendaraan_edit" type="file" name="foto" accept="image/*"
                                    class="w-full text-sm text-[#0A0E2E] file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0A0E2E] file:text-white hover:file:bg-[#120F8B] border border-[#DEE2E7] rounded-xl cursor-pointer bg-white p-1.5" />
                                <span class="text-xs text-[#495465] mt-1 block">Format: JPG, PNG, WEBP (Maksimal 3MB). Kosongkan jika tidak ingin mengubah foto.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Nilai & Perolehan -->
                    <div class="pt-5 border-t border-[#DEE2E7]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0A0E2E] mb-3 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-[#0A0E2E] text-[#ffa916] inline-flex items-center justify-center text-xs">2</span>
                            <span>Nilai & Data Perolehan</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <x-ui.input type="number" label="Tahun Perolehan" name="tahun_perolehan"
                                    value="{{ $isEditOld ? old('tahun_perolehan') : $kendaraan->tahun_perolehan }}" />
                            </div>

                            <div>
                                <x-ui.input label="Sumber Dana" name="sumber_dana"
                                    value="{{ $isEditOld ? old('sumber_dana') : ($kendaraan->sumber_dana ?: 'DM') }}" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Harga Perolehan (Rp)" name="harga_perolehan"
                                    value="{{ $isEditOld ? old('harga_perolehan') : $kendaraan->harga_perolehan }}" min="0" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Masa Manfaat (Tahun)" name="masa_manfaat"
                                    value="{{ $isEditOld ? old('masa_manfaat') : ($kendaraan->masa_manfaat ?: 7) }}" min="1" max="30" />
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Operasional & Servis -->
                    <div class="pt-5 border-t border-[#DEE2E7]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0A0E2E] mb-3 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-[#0A0E2E] text-[#ffa916] inline-flex items-center justify-center text-xs">3</span>
                            <span>Operasional & Servis Berkala</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                @php $valKondisi = $isEditOld ? old('kondisi') : $kendaraan->kondisi; @endphp
                                <x-ui.select label="Kondisi Fisik" name="kondisi" required>
                                    <option value="Baik" @selected($valKondisi === 'Baik')>Baik</option>
                                    <option value="Rusak Ringan" @selected($valKondisi === 'Rusak Ringan')>Rusak Ringan</option>
                                    <option value="Rusak Berat" @selected($valKondisi === 'Rusak Berat')>Rusak Berat</option>
                                </x-ui.select>
                            </div>

                            <div>
                                @php $valStatus = $isEditOld ? old('status') : $kendaraan->status; @endphp
                                <x-ui.select label="Status Operasional" name="status" required>
                                    <option value="Tersedia" @selected($valStatus === 'Tersedia')>Tersedia</option>
                                    <option value="Digunakan" @selected($valStatus === 'Digunakan')>Digunakan</option>
                                    <option value="Dalam Perawatan" @selected($valStatus === 'Dalam Perawatan')>Dalam Perawatan</option>
                                </x-ui.select>
                            </div>

                            <div>
                                <x-ui.input label="Penanggung Jawab / Driver" name="penanggung_jawab"
                                    value="{{ $isEditOld ? old('penanggung_jawab') : $kendaraan->penanggung_jawab }}" />
                            </div>

                            <div>
                                <x-ui.input type="number" label="Interval Servis (Bulan)" name="interval_servis_bulan"
                                    value="{{ $isEditOld ? old('interval_servis_bulan') : ($kendaraan->interval_servis_bulan ?: 6) }}" min="1" max="36" required />
                            </div>

                            <div>
                                <x-ui.input type="date" label="Tanggal Servis Terakhir" name="tanggal_servis_terakhir"
                                    value="{{ $isEditOld ? old('tanggal_servis_terakhir') : ($kendaraan->tanggal_servis_terakhir ? date('Y-m-d', strtotime($kendaraan->tanggal_servis_terakhir)) : '') }}" />
                            </div>

                            <div>
                                <x-ui.input type="date" label="Pajak STNK Tahunan" name="tanggal_pajak_stnk"
                                    value="{{ $isEditOld ? old('tanggal_pajak_stnk') : ($kendaraan->tanggal_pajak_stnk ? date('Y-m-d', strtotime($kendaraan->tanggal_pajak_stnk)) : '') }}" />
                            </div>

                            <div class="sm:col-span-2">
                                <x-ui.textarea label="Keterangan Tambahan" name="keterangan" rows="2">{{ $isEditOld ? old('keterangan') : $kendaraan->keterangan }}</x-ui.textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2.5 mt-5 pt-4 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="editModalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
