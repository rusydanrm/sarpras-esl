<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Nama Barang & Identitas</th>
                    <th scope="col" class="text-left">Ruangan & Gedung</th>
                    <th scope="col" class="text-center">Kuantitas</th>
                    <th scope="col" class="text-left">Kondisi Fisik</th>
                    <th scope="col" class="text-right">Harga Satuan</th>
                    <th scope="col" class="text-right">Total Perolehan</th>
                    <th scope="col" class="text-right">Nilai Buku</th>
                    <th scope="col" class="text-left">Sumber & Tahun</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($preview as $b)
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold tabular-nums">
                            {{ $loop->iteration + ($preview->currentPage() - 1) * $preview->perPage() }}
                        </td>
                        <td>
                            <div class="min-w-0 max-w-[240px]">
                                <div class="font-bold text-[#0A0E2E] text-xs sm:text-sm truncate" title="{{ $b->nama_barang }}">
                                    {{ $b->nama_barang }}
                                </div>
                                @if ($b->kode_barang)
                                    <span class="text-xs font-mono text-[#495465] block mt-0.5">
                                        {{ $b->kode_barang }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="max-w-[210px] xl:max-w-[260px]">
                                @if ($b->ruangan)
                                    <div class="font-semibold text-xs text-[#0A0E2E] truncate" title="{{ $b->ruangan->nama_ruang }}">{{ $b->ruangan->nama_ruang }}</div>
                                    <div class="text-xs text-[#495465] truncate">{{ $b->ruangan->gedung?->nama_gedung ?? '-' }}</div>
                                @else
                                    <span class="text-[#495465] text-xs">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center font-bold text-xs text-[#0A0E2E] tabular-nums whitespace-nowrap">
                            {{ number_format($b->jumlah, 0, ',', '.') }} <span class="text-xs font-normal text-[#495465]">{{ $b->satuan ?? 'Unit' }}</span>
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @if ($b->kondisi_baik > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $b->kondisi_baik }} Baik
                                    </span>
                                @endif
                                @if ($b->kondisi_rusak_ringan > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 tabular-nums">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        {{ $b->kondisi_rusak_ringan }} Rusak Ringan
                                    </span>
                                @endif
                                @if ($b->kondisi_rusak_berat > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 tabular-nums">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        {{ $b->kondisi_rusak_berat }} Rusak Berat
                                    </span>
                                @endif
                                @if ($b->kondisi_baik == 0 && $b->kondisi_rusak_ringan == 0 && $b->kondisi_rusak_berat == 0)
                                    <span class="text-[#495465] text-xs">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-right text-xs font-medium text-[#495465] tabular-nums whitespace-nowrap">
                            {{ $b->harga_satuan ? 'Rp ' . number_format($b->harga_satuan, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right text-xs font-bold text-[#0A0E2E] tabular-nums whitespace-nowrap">
                            Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="text-right whitespace-nowrap">
                            @if ($b->tahun_perolehan)
                                <div class="text-xs font-bold tabular-nums {{ $b->nilai_buku <= 0 && $b->total_harga > 0 ? 'text-[#495465]' : 'text-emerald-700' }}">
                                    Rp {{ number_format($b->nilai_buku, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-[#495465] tabular-nums">
                                    Susut: Rp {{ number_format($b->akumulasi_penyusutan, 0, ',', '.') }} ({{ $b->masa_pakai }} thn)
                                </div>
                            @else
                                <span class="text-xs font-bold text-[#0A0E2E] tabular-nums">Rp {{ number_format($b->total_harga, 0, ',', '.') }}</span>
                                <span class="block text-xs text-[#495465]">Thn belum diisi</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-xs font-semibold text-[#0A0E2E]">{{ $b->sumber_dana ?: '-' }}</span>
                                <span class="text-xs text-[#495465] tabular-nums">Thn: {{ $b->tahun_perolehan ?: '-' }}</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-12">
                            <div class="w-12 h-12 rounded-2xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#495465] mx-auto mb-3">
                                <x-heroicon-o-document-magnifying-glass class="w-6 h-6" />
                            </div>
                            <p class="font-bold text-sm text-[#0A0E2E]">Tidak ada data inventaris</p>
                            <p class="text-xs text-[#495465] mt-1">Coba sesuaikan kata kunci pencarian atau kombinasi filter Anda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $preview->links() }}
    </div>
</div>