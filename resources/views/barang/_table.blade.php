<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th class="text-center w-12">No</th>
                    <th class="text-left">Barang & Spesifikasi</th>
                    <th class="text-left">Ruangan & Gedung</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-left">Kondisi Unit</th>
                    <th class="text-right">Harga Perolehan</th>
                    <th class="text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $b)
                    @php
                        $bolehEdit = auth()->user()->role === 'admin'
                            || (auth()->user()->role === 'dosen_tendik' && $b->ruangan?->dikoordinasiOleh(auth()->id()));
                    @endphp
                    <tr>
                        <td class="text-center text-[#6C7E75] text-xs font-semibold">
                            {{ $loop->iteration + ($barang->currentPage() - 1) * $barang->perPage() }}
                        </td>
                        <td>
                            <div class="min-w-0 max-w-[240px]">
                                <a href="{{ route('rekomendasi.show', $b->barang_id) }}"
                                    class="font-bold text-[#0A0E2E] hover:text-[#ffa916] transition-colors text-xs sm:text-sm truncate block"
                                    title="{{ $b->nama_barang }}">
                                    {{ $b->nama_barang }}
                                </a>
                                <div class="flex items-center gap-1.5 mt-0.5 text-xs text-[#6C7E75]">
                                    @if ($b->kode_barang)
                                        <span class="font-mono text-[11px] text-[#6C7E75]">
                                            {{ $b->kode_barang }}
                                        </span>
                                    @endif
                                    @if ($b->merek_tipe && !str_contains(strtolower($b->nama_barang), strtolower($b->merek_tipe)))
                                        <span class="truncate max-w-[120px] text-[#9EA9B9]">· {{ $b->merek_tipe }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="max-w-[210px] xl:max-w-[260px]">
                                @if ($b->ruangan)
                                    @if ($bolehEdit)
                                        <a href="{{ route('ruangan.show', $b->ruangan) }}"
                                            class="text-xs font-semibold text-[#0A0E2E] hover:text-[#120F8B] hover:underline block truncate"
                                            title="{{ $b->ruangan->nama_ruang }}">
                                            {{ $b->ruangan->nama_ruang }}
                                        </a>
                                    @else
                                        <span class="text-xs font-semibold text-[#0A0E2E] block truncate"
                                            title="{{ $b->ruangan->nama_ruang }}">
                                            {{ $b->ruangan->nama_ruang }}
                                        </span>
                                    @endif
                                    <span class="text-[11px] text-[#6C7E75] block truncate">
                                        {{ $b->ruangan->gedung?->nama_gedung ?? '-' }}
                                    </span>
                                @else
                                    <span class="text-[#9EA9B9] text-xs italic">Tanpa Ruangan</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-xl bg-[#F4F6F5] border border-[#E9EFEF] text-xs font-bold text-[#0A0E2E]">
                                {{ $b->jumlah }} {{ $b->satuan }}
                            </span>
                        </td>
                        <td>
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($b->kondisi_baik > 0)
                                    <span class="badge-table success">{{ $b->kondisi_baik }} Baik</span>
                                @endif
                                @if ($b->kondisi_rusak_ringan > 0)
                                    <span class="badge-table warning">{{ $b->kondisi_rusak_ringan }} RR</span>
                                @endif
                                @if ($b->kondisi_rusak_berat > 0)
                                    <span class="badge-table danger">{{ $b->kondisi_rusak_berat }} RB</span>
                                @endif
                                @if ($b->kondisi_baik == 0 && $b->kondisi_rusak_ringan == 0 && $b->kondisi_rusak_berat == 0)
                                    <span class="text-xs text-[#9EA9B9]">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="font-bold text-xs text-[#0A0E2E]">
                                Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                            </div>
                            @if ($b->total_harga > 0 && $b->tahun_perolehan)
                                <div class="text-[10px] font-semibold {{ $b->nilai_buku <= 0 ? 'text-[#9EA9B9]' : 'text-emerald-600' }}">
                                    Buku: Rp {{ number_format($b->nilai_buku, 0, ',', '.') }}
                                </div>
                            @elseif ($b->harga_satuan > 0 && $b->jumlah > 1)
                                <div class="text-[10px] text-[#9EA9B9]">
                                    @ Rp {{ number_format($b->harga_satuan, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- Detail / Rekomendasi Button -->
                                <a href="{{ route('rekomendasi.show', $b->barang_id) }}"
                                    class="table-btn-action"
                                    title="Lihat Detail Barang">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </a>

                                @if ($bolehEdit)
                                    <!-- Edit Button -->
                                    <button type="button"
                                        class="table-btn-action edit"
                                        title="Edit Data Barang"
                                        @click="modalOpen = true; editData = {{ Illuminate\Support\Js::from($b) }}">
                                        <x-heroicon-o-pencil class="w-4 h-4" />
                                    </button>

                                    <!-- Delete Button -->
                                    <x-ui.confirm-delete-form action="{{ route('barang.destroy', $b) }}"
                                        title="Hapus Barang"
                                        message="Barang '{{ $b->nama_barang }}' akan dihapus permanen dari data inventaris."
                                        buttonClass="table-btn-action delete">
                                        <x-heroicon-o-trash class="w-4 h-4" />
                                    </x-ui.confirm-delete-form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F4F6F5] border border-[#E9EFEF] flex items-center justify-center mx-auto text-[#6C7E75] mb-3">
                                <x-heroicon-o-inbox class="w-6 h-6" />
                            </div>
                            <p class="text-sm font-semibold text-[#0A0E2E]">Tidak ada data barang ditemukan</p>
                            <p class="text-xs text-[#6C7E75] mt-1">Coba sesuaikan kata kunci pencarian atau filter kategori di atas.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#E9EFEF] bg-white">
        {{ $barang->links() }}
    </div>
</div>