<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Ruangan & Gedung</th>
                    <th scope="col" class="text-left">Posisi & Lantai</th>
                    <th scope="col" class="text-left">Dimensi & Luas</th>
                    <th scope="col" class="text-left">Koordinator</th>
                    <th scope="col" class="text-center">Total Aset</th>
                    <th scope="col" class="text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ruangan as $r)
                    @php 
                        $bolehEdit = auth()->user()->role === 'admin' || $r->dikoordinasiOleh(auth()->id()); 
                    @endphp
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold whitespace-nowrap tabular-nums">
                            {{ $loop->iteration + ($ruangan->currentPage() - 1) * $ruangan->perPage() }}
                        </td>
                        <td class="whitespace-normal min-w-[190px] max-w-[260px]">
                            <div class="min-w-0">
                                <a href="{{ route('ruangan.show', $r) }}"
                                    class="font-bold text-[#181B21] hover:text-[#120F8B] transition-colors text-xs sm:text-sm leading-snug break-words block"
                                    title="{{ $r->nama_ruang }}">
                                    {{ $r->nama_ruang }}
                                </a>
                                <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mt-0.5 text-xs text-[#495465]">
                                    <span class="font-mono text-xs text-[#495465] tabular-nums">
                                        {{ $r->kode_ruang ?? '-' }}
                                    </span>
                                    <span class="text-[#495465]">· {{ $r->gedung->nama_gedung }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-xs font-semibold text-[#181B21] tabular-nums">
                                Lantai {{ $r->lantai }}
                            </div>
                            <div class="text-xs text-[#495465]">
                                Wing {{ $r->wing ?? '-' }} {{ $r->lokasi ? '· ' . $r->lokasi : '' }}
                            </div>
                        </td>
                        <td class="whitespace-nowrap tabular-nums">
                            <div class="text-xs font-bold text-[#181B21] tabular-nums">
                                {{ number_format($r->luas_m2, 2) }} m²
                            </div>
                            <div class="text-xs text-[#495465] tabular-nums">
                                {{ $r->panjang_m }} × {{ $r->lebar_m }} m
                            </div>
                        </td>
                        <td>
                            @if ($r->koordinator->isNotEmpty())
                                <div class="flex flex-wrap gap-1 max-w-[220px]">
                                    @foreach ($r->koordinator as $k)
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg bg-[#F7F8F9] border border-[#DEE2E7] text-xs font-medium text-[#495465]" title="{{ $k->nama }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#120F8B] shrink-0"></span>
                                            <span class="truncate max-w-[130px]">{{ $k->nama }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[#495465] text-xs italic">Belum ditentukan</span>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap tabular-nums">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-xl bg-[#F7F8F9] border border-[#DEE2E7] text-xs font-bold text-[#181B21] tabular-nums">
                                {{ $r->barang_count ?? 0 }} Barang
                            </span>
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- Detail Button -->
                                <a href="{{ route('ruangan.show', $r) }}"
                                    class="table-btn-action"
                                    aria-label="Buka ruangan {{ $r->nama_ruang }}"
                                    title="Buka Ruangan">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </a>

                                @if ($bolehEdit)
                                    @php
                                        $dataEdit = $r->toArray();
                                        $dataEdit['koordinator_ids'] = $r->koordinator->pluck('user_id');
                                    @endphp
                                    <!-- Edit Button -->
                                    <button type="button"
                                        class="table-btn-action edit"
                                        aria-label="Edit ruangan {{ $r->nama_ruang }}"
                                        title="Edit Ruangan"
                                        @click="editRuangan({{ Illuminate\Support\Js::from($dataEdit) }})">
                                        <x-heroicon-o-pencil class="w-4 h-4" />
                                    </button>
                                @endif

                                @if (auth()->user()->role === 'admin')
                                    <!-- Delete Button -->
                                    <x-ui.confirm-delete-form action="{{ route('ruangan.destroy', $r) }}"
                                        title="Hapus Ruangan"
                                        ariaLabel="Hapus ruangan {{ $r->nama_ruang }}"
                                        message="Ruangan '{{ $r->nama_ruang }}' beserta seluruh data barang di dalamnya akan dihapus permanen."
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
                            <div class="w-12 h-12 rounded-2xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-3">
                                <x-heroicon-o-home-modern class="w-6 h-6" />
                            </div>
                            <p class="text-sm font-semibold text-[#181B21]">Tidak ada data ruangan ditemukan</p>
                            <p class="text-xs text-[#495465] mt-1">Coba sesuaikan kata kunci pencarian atau filter gedung.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $ruangan->links() }}
    </div>
</div>
