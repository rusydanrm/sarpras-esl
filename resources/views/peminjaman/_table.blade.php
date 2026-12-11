<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Objek & Jenis</th>
                    <th scope="col" class="text-left">Peminjam</th>
                    <th scope="col" class="text-left">Rentang Jadwal</th>
                    <th scope="col" class="text-left">Keperluan</th>
                    <th scope="col" class="text-left">Status</th>
                    <th scope="col" class="text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $p)
                    @php
                        $initial = strtoupper(mb_substr($p->peminjam->nama ?? 'U', 0, 1));
                        $isRuangan = $p->jenis_peminjaman === 'Ruangan';
                    @endphp
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold tabular-nums">
                            {{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}
                        </td>
                        <td class="whitespace-normal min-w-[190px]">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold shrink-0 border
                                    @if ($isRuangan) bg-blue-50 border-blue-200 text-blue-800 @else bg-[#120F8B]/10 border-[#120F8B]/20 text-[#120F8B] @endif">
                                    @if ($isRuangan)
                                        <x-heroicon-o-home-modern class="w-4 h-4" />
                                    @else
                                        <x-heroicon-o-cube class="w-4 h-4" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#181B21] text-sm leading-snug">
                                        {{ $p->nama_objek }}
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-xs text-[#495465]">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-bold border
                                            @if ($isRuangan) bg-blue-50 text-blue-800 border-blue-200 @else bg-[#120F8B]/10 text-[#120F8B] border-[#120F8B]/20 @endif">
                                            {{ $p->jenis_peminjaman }}
                                        </span>
                                        @if ($isRuangan && $p->ruangan?->gedung)
                                            <span>• {{ $p->ruangan->gedung->nama_gedung }}</span>
                                        @elseif (!$isRuangan && $p->barang?->ruangan)
                                            <span>• di {{ $p->barang->ruangan->nama_ruang }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-normal min-w-[150px]">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-[#120F8B]/10 border border-[#120F8B]/15 flex items-center justify-center text-xs font-bold text-[#120F8B] shrink-0">
                                    {{ $initial }}
                                </div>
                                <div class="font-semibold text-[#181B21] text-xs leading-snug">
                                    {{ $p->peminjam->nama }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-xs tabular-nums whitespace-nowrap">
                                <div class="font-bold text-[#181B21] flex items-center gap-1.5">
                                    <x-heroicon-o-calendar class="w-3.5 h-3.5 text-[#495465] shrink-0" />
                                    <span>{{ $p->tanggal_mulai->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="text-xs text-[#495465] mt-0.5 flex items-center gap-1.5">
                                    <span>s.d.</span>
                                    <span>{{ $p->tanggal_selesai->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-normal min-w-[190px] max-w-xs">
                            <p class="text-xs text-[#495465] line-clamp-2 leading-relaxed" title="{{ $p->keterangan }}">
                                {{ $p->keterangan }}
                            </p>
                        </td>
                        <td>
                            @if ($p->status === 'Diajukan')
                                <span class="badge-table warning">Diajukan</span>
                            @elseif ($p->status === 'Disetujui')
                                <span class="badge-table success">Disetujui</span>
                            @elseif ($p->status === 'Dikembalikan')
                                <span class="badge-table accent">Dikembalikan</span>
                            @elseif ($p->status === 'Ditolak')
                                <span class="badge-table danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- Detail Button (Eye) -->
                                <button type="button"
                                    class="table-btn-action"
                                    aria-label="Lihat detail peminjaman #{{ $p->peminjaman_id }}"
                                    title="Lihat Detail Peminjaman"
                                    @click="bukaDetail({{ Illuminate\Support\Js::from($p) }})">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </button>

                                @if ($p->status === 'Diajukan' && in_array(auth()->user()->role, ['pimpinan', 'admin']))
                                    <!-- Setujui Button -->
                                    <form method="POST" action="{{ route('peminjaman.setujui', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/35">
                                            <x-heroicon-o-check-circle class="w-4 h-4" />
                                            <span>Setujui</span>
                                        </button>
                                    </form>

                                    <!-- Tolak Button -->
                                    <button type="button"
                                        class="table-btn-action delete"
                                        aria-label="Tolak peminjaman #{{ $p->peminjaman_id }}"
                                        title="Tolak Peminjaman"
                                        @click="bukaTolakModal({{ $p->peminjaman_id }})">
                                        <x-heroicon-o-x-mark class="w-4 h-4" />
                                    </button>
                                @endif

                                @if ($p->status === 'Disetujui' && auth()->user()->role === 'admin')
                                    <!-- Tandai Dikembalikan Button -->
                                    <form method="POST" action="{{ route('peminjaman.kembalikan', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-[#120F8B] text-white hover:bg-[#0A0E2E] text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/35">
                                            <x-heroicon-o-arrow-path-rounded-square class="w-4 h-4" />
                                            <span>Kembalikan</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-3">
                                <x-heroicon-o-calendar-days class="w-6 h-6" />
                            </div>
                            <p class="text-sm font-semibold text-[#181B21]">Tidak ada data peminjaman ditemukan</p>
                            <p class="text-xs text-[#495465] mt-1">Belum ada permohonan peminjaman dengan filter status atau kata kunci yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $peminjaman->links() }}
    </div>
</div>