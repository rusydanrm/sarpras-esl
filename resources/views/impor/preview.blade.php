<x-layouts.app title="Pratinjau Hasil Impor Data">
    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Pratinjau &amp; Validasi Data Impor</h1>
                <p class="text-xs text-[#495465] font-medium mt-0.5">Periksa hasil pembacaan berkas sebelum data disimpan secara permanen ke dalam basis data inventaris</p>
            </div>

            <div class="flex items-center gap-2">
                <x-ui.button href="{{ route('impor.index') }}" variant="outline" size="sm">
                    <x-heroicon-o-arrow-left class="w-4 h-4 text-[#495465]" />
                    <span>Kembali / Unggah Ulang</span>
                </x-ui.button>
            </div>
        </div>

        <!-- 3 Metric Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 tabular-nums">
            <div class="bg-white border border-[#DEE2E7] rounded-2xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-[#495465]">Total Baris Diproses</div>
                    <div class="text-2xl font-extrabold text-[#181B21] mt-1">{{ count($valid) + count($gagal) }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#120F8B]/10 text-[#120F8B] flex items-center justify-center font-bold">
                    <x-heroicon-o-queue-list class="w-5 h-5" />
                </div>
            </div>

            <div class="bg-emerald-50/60 border border-emerald-200 rounded-2xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-emerald-800">Baris Valid &amp; Siap Simpan</div>
                    <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ count($valid) }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    <x-heroicon-o-check-circle class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-red-50/60 border border-red-200 rounded-2xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-red-800">Baris Ditolak / Gagal</div>
                    <div class="text-2xl font-extrabold text-red-700 mt-1">{{ count($gagal) }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-700 flex items-center justify-center font-bold">
                    <x-heroicon-o-x-circle class="w-6 h-6" />
                </div>
            </div>
        </div>

        <!-- DAFTAR BARIS GAGAL (JIKA ADA) -->
        @if (count($gagal))
            <div class="bg-white border border-rose-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-4 text-rose-700">
                    <x-heroicon-o-exclamation-circle class="w-5 h-5 shrink-0" />
                    <div>
                        <h2 class="text-sm font-bold text-rose-900">Baris Tidak Memenuhi Syarat ({{ count($gagal) }} Data Ditolak)</h2>
                        <p class="text-xs text-rose-600 mt-0.5">Baris-baris ini akan otomatis dilewati dan tidak akan dimasukkan ke dalam database.</p>
                    </div>
                </div>

                <div class="max-h-[45vh] overflow-auto rounded-xl border border-rose-100">
                    <table class="w-full text-xs text-left min-w-[650px]">
                        <thead class="bg-rose-50 text-rose-800 uppercase text-xs font-bold tracking-wider sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-center w-16">Baris</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3">Penyebab Kegagalan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-100">
                            @foreach ($gagal as $g)
                                <tr class="hover:bg-rose-50/30 transition-colors">
                                    <td class="px-4 py-3 text-center font-bold text-rose-700 bg-rose-50/40">
                                        #{{ $g['baris'] }}
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-[#0A0E2E]">
                                        {{ $g['nama_barang'] ?: '(Nama barang kosong)' }}
                                    </td>
                                    <td class="px-4 py-3 text-rose-600 font-medium">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            {{ $g['alasan'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- DAFTAR BARIS VALID -->
        <div class="bg-white border border-[#DEE2E7] rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-check-badge class="w-5 h-5 text-emerald-600" />
                    <h2 class="text-sm font-bold text-[#0A0E2E]">Data Valid Terverifikasi ({{ count($valid) }} Item Siap Masuk Inventaris)</h2>
                </div>
                <div class="text-xs text-[#495465]">
                    Menampilkan seluruh baris yang berhasil diparsing
                </div>
            </div>

            @if (count($valid))
                <div class="max-h-[60vh] overflow-auto rounded-xl border border-[#DEE2E7]">
                    <table class="w-full text-xs text-left min-w-[750px] tabular-nums">
                        <thead class="bg-[#F7F8F9] text-[#495465] uppercase text-xs font-bold tracking-wider sticky top-0 z-10 border-b border-[#DEE2E7]">
                            <tr>
                                <th class="px-4 py-3 text-center w-12">No</th>
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3">Merek / Tipe</th>
                                <th class="px-4 py-3">Ruangan</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3">Kondisi Fisik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E9EFEF]">
                            @foreach ($valid as $v)
                                <tr class="hover:bg-[#F7F8F9]/80 transition-colors">
                                    <td class="px-4 py-3 text-center font-medium text-[#495465] text-xs">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-[#0A0E2E]">{{ $v['nama_barang'] }}</div>
                                        @if (!empty($v['kode_barang']) || !empty($v['nup']))
                                            <div class="text-xs text-[#495465] mt-0.5">
                                                {{ $v['kode_barang'] ?: '-' }} • NUP: {{ $v['nup'] ?: '-' }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-[#0A0E2E]">
                                        {{ $v['merek_tipe'] ?: '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#120F8B]/10 text-[#120F8B] font-semibold text-xs border border-[#120F8B]/20">
                                            <x-heroicon-o-building-office-2 class="w-3 h-3" />
                                            {{ $v['kode_ruang'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-[#0A0E2E]">
                                        {{ $v['jumlah'] }} <span class="font-normal text-xs text-[#495465]">{{ $v['satuan'] ?: 'Unit' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                            @if (($v['kondisi_baik'] ?? 0) > 0)
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200">
                                                    {{ $v['kondisi_baik'] }} Baik
                                                </span>
                                            @endif
                                            @if (($v['kondisi_rusak_ringan'] ?? 0) > 0)
                                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold border border-amber-200">
                                                    {{ $v['kondisi_rusak_ringan'] }} Rusak Ringan
                                                </span>
                                            @endif
                                            @if (($v['kondisi_rusak_berat'] ?? 0) > 0)
                                                <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold border border-rose-200">
                                                    {{ $v['kondisi_rusak_berat'] }} Rusak Berat
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-rose-600 bg-rose-50/50 rounded-xl border border-rose-100">
                    <x-heroicon-o-exclamation-triangle class="w-8 h-8 mx-auto mb-2 text-rose-500" />
                    <div class="font-bold text-sm">Tidak ada baris valid yang dapat disimpan.</div>
                    <div class="text-xs text-rose-600 mt-1">Silakan sesuaikan format berkas atau baris teks Anda, lalu unggah kembali.</div>
                </div>
            @endif
        </div>

        <!-- Sticky Clear Action Bar -->
        <div class="sticky bottom-4 z-20 bg-white border border-[#DEE2E7] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
            <div class="text-xs text-[#495465] flex items-center gap-2">
                <x-heroicon-o-information-circle class="w-4 h-4 text-[#120F8B] shrink-0" />
                <span>Tekan <strong>Konfirmasi &amp; Simpan</strong> untuk mendaftarkan <strong class="tabular-nums">{{ count($valid) }}</strong> data ke basis data aset sarpras.</span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto justify-end">
                <x-ui.button href="{{ route('impor.index') }}" variant="outline" class="w-full sm:w-auto">
                    Batalkan &amp; Kembali
                </x-ui.button>

                @if (count($valid))
                    <form method="POST" action="{{ route('impor.simpan') }}" class="w-full sm:w-auto">
                        @csrf
                        <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto tabular-nums">
                            <x-heroicon-o-check class="w-4 h-4" />
                            <span>Konfirmasi &amp; Simpan ({{ count($valid) }} Data)</span>
                        </x-ui.button>
                    </form>
                @endif
            </div>
        </div>

    </div>
</x-layouts.app>