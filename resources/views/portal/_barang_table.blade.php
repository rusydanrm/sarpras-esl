<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Barang &amp; Identitas</th>
                    <th scope="col" class="text-left">Merek / Tipe</th>
                    <th scope="col" class="text-center">Tahun</th>
                    <th scope="col" class="text-right">Kuantitas</th>
                    <th scope="col" class="text-right">Harga Satuan</th>
                    <th scope="col" class="text-right">Total Perolehan</th>
                    <th scope="col" class="text-left">Sumber Dana</th>
                    <th scope="col" class="text-left">Kondisi Fisik</th>
                    <th scope="col" class="text-left">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $b)
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold tabular-nums">
                            {{ $loop->iteration + ($barang->currentPage() - 1) * $barang->perPage() }}
                        </td>

                        <!-- Barang & Identitas -->
                        <td>
                            <div class="min-w-[180px] max-w-[240px]">
                                <div class="font-bold text-[#181B21] text-xs sm:text-sm" title="{{ $b->nama_barang }}">
                                    {{ $b->nama_barang }}
                                </div>
                                @if ($b->kode_barang)
                                    <div class="text-xs font-mono text-[#495465] mt-0.5">
                                        {{ $b->kode_barang }}
                                    </div>
                                @endif
                            </div>
                        </td>

                        <!-- Merek & Tipe -->
                        <td>
                            <span class="text-xs text-[#181B21] font-medium">
                                {{ $b->merek_tipe ?: '-' }}
                            </span>
                        </td>

                        <!-- Tahun Perolehan -->
                        <td class="text-center tabular-nums whitespace-nowrap">
                            <span class="text-xs text-[#181B21] font-semibold">
                                {{ $b->tahun_perolehan ?: '-' }}
                            </span>
                        </td>

                        <!-- Kuantitas -->
                        <td class="text-right tabular-nums whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-[#F7F8F9] border border-[#DEE2E7] text-[#181B21]">
                                {{ $b->jumlah }} {{ $b->satuan }}
                            </span>
                        </td>

                        <!-- Harga Satuan -->
                        <td class="text-right text-xs text-[#495465] tabular-nums whitespace-nowrap">
                            Rp {{ number_format($b->harga_satuan, 0, ',', '.') }}
                        </td>

                        <!-- Total Perolehan -->
                        <td class="text-right text-xs font-bold text-[#181B21] tabular-nums whitespace-nowrap">
                            Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                        </td>

                        <!-- Sumber Dana -->
                        <td class="whitespace-nowrap">
                            <span class="text-xs text-[#495465]">
                                {{ $b->sumber_dana ?: '-' }}
                            </span>
                        </td>

                        <!-- Kondisi Fisik -->
                        <td>
                            <div class="flex flex-wrap gap-1.5 tabular-nums">
                                @if ($b->kondisi_baik > 0)
                                    <span class="badge-table success">
                                        <span>{{ $b->kondisi_baik }} Baik</span>
                                    </span>
                                @endif
                                @if ($b->kondisi_rusak_ringan > 0)
                                    <span class="badge-table warning">
                                        <span>{{ $b->kondisi_rusak_ringan }} Rusak Ringan</span>
                                    </span>
                                @endif
                                @if ($b->kondisi_rusak_berat > 0)
                                    <span class="badge-table danger">
                                        <span>{{ $b->kondisi_rusak_berat }} Rusak Berat</span>
                                    </span>
                                @endif
                                @if ($b->kondisi_baik == 0 && $b->kondisi_rusak_ringan == 0 && $b->kondisi_rusak_berat == 0)
                                    <span class="text-xs text-[#495465]">-</span>
                                @endif
                            </div>
                        </td>

                        <!-- Keterangan -->
                        <td class="max-w-[180px]">
                            <span class="text-xs text-[#495465] truncate block" title="{{ $b->keterangan }}">
                                {{ $b->keterangan ?: '-' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-12 px-4 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F4F6F5] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-3">
                                <x-heroicon-o-inbox class="w-6 h-6 opacity-40" />
                            </div>
                            <p class="text-sm font-bold text-[#0A0E2E]">Belum ada barang di ruangan ini</p>
                            <p class="text-xs text-[#495465] mt-1">Coba sesuaikan filter kondisi barang di atas.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $barang->links() }}
    </div>
</div>