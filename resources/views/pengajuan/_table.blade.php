<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Tanggal & Pemohon</th>
                    <th scope="col" class="text-left">Jenis & Objek</th>
                    <th scope="col" class="text-left">Deskripsi Kebutuhan</th>
                    <th scope="col" class="text-left">Status Alur</th>
                    <th scope="col" class="text-center w-36">Aksi & Alur</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuan as $p)
                    @php
                        $initial = strtoupper(mb_substr($p->pemohon->nama ?? 'U', 0, 1));
                    @endphp
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold tabular-nums">
                            {{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}
                        </td>
                        <td class="whitespace-normal min-w-[180px]">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#120F8B]/10 border border-[#120F8B]/15 flex items-center justify-center text-xs font-bold text-[#120F8B] shrink-0">
                                    {{ $initial }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#181B21] text-sm leading-snug">
                                        {{ $p->pemohon->nama }}
                                    </div>
                                    <div class="text-xs text-[#495465] flex items-center gap-1.5 mt-0.5 tabular-nums">
                                        <x-heroicon-o-calendar class="w-3.5 h-3.5 text-[#495465] shrink-0" />
                                        <span>{{ $p->tanggal_pengajuan->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-normal min-w-[180px]">
                            <div class="flex flex-col gap-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold w-fit
                                    @if ($p->jenis_pengajuan === 'Pengadaan') bg-blue-50 text-blue-800 border border-blue-200
                                    @elseif ($p->jenis_pengajuan === 'Perbaikan') bg-amber-50 text-amber-800 border border-amber-200
                                    @elseif ($p->jenis_pengajuan === 'Pemeliharaan') bg-emerald-50 text-emerald-800 border border-emerald-200
                                    @else bg-[#120F8B]/10 text-[#120F8B] border border-[#120F8B]/20
                                    @endif">
                                    {{ $p->jenis_pengajuan }}
                                </span>
                                <div class="text-xs font-semibold text-[#181B21] leading-snug">
                                    @if ($p->barang)
                                        <a href="{{ route('rekomendasi.show', $p->barang_id) }}" class="hover:text-[#120F8B] hover:underline transition-colors">
                                            {{ $p->barang->nama_barang }}
                                        </a>
                                        @if ($p->barang->ruangan)
                                            <span class="text-xs text-[#495465] block font-normal mt-0.5">
                                                di {{ $p->barang->ruangan->nama_ruang }}
                                            </span>
                                        @endif
                                    @elseif ($p->ruangan)
                                        @php
                                            $bolehBukaRuang = auth()->user()->role === 'admin'
                                                || (auth()->user()->role === 'dosen_tendik' && $p->ruangan->dikoordinasiOleh(auth()->id()));
                                        @endphp
                                        @if ($bolehBukaRuang)
                                            <a href="{{ route('ruangan.show', $p->ruangan) }}" class="hover:text-[#120F8B] hover:underline transition-colors">
                                                {{ $p->ruangan->nama_ruang }}
                                            </a>
                                        @else
                                            <span>{{ $p->ruangan->nama_ruang }}</span>
                                        @endif
                                    @else
                                        <span class="text-[#495465] italic">Usulan Pengadaan</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-normal min-w-[200px] max-w-xs">
                            <p class="text-xs text-[#495465] line-clamp-2 leading-relaxed" title="{{ $p->deskripsi }}">
                                {{ $p->deskripsi }}
                            </p>
                        </td>
                        <td>
                            @if ($p->status === 'Diajukan')
                                <span class="badge-table warning">Diajukan</span>
                            @elseif ($p->status === 'Diverifikasi')
                                <span class="badge-table accent">Diverifikasi</span>
                            @elseif ($p->status === 'Disetujui')
                                <span class="badge-table success">Disetujui</span>
                            @elseif ($p->status === 'Diproses')
                                <span class="badge-table warning">Diproses</span>
                            @elseif ($p->status === 'Selesai')
                                <span class="badge-table success">Selesai</span>
                            @elseif ($p->status === 'Ditolak')
                                <span class="badge-table danger">Ditolak</span>
                                @if ($p->catatan_verifikasi)
                                    <span class="text-xs text-red-700 block mt-0.5 truncate max-w-[160px]" title="{{ $p->catatan_verifikasi }}">
                                        "{{ $p->catatan_verifikasi }}"
                                    </span>
                                @endif
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- Detail Button (Eye) -->
                                <button type="button"
                                    class="table-btn-action"
                                    aria-label="Lihat detail pengajuan #{{ $p->pengajuan_id }}"
                                    title="Lihat Detail & Riwayat Pengajuan"
                                    @click="bukaDetail({{ Illuminate\Support\Js::from($p) }})">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </button>

                                <!-- Action Workflow Form Buttons -->
                                @if ($p->status === 'Diajukan' && auth()->user()->role === 'admin')
                                    <form method="POST" action="{{ route('pengajuan.verifikasi', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-[#120F8B] text-white hover:bg-[#0A0E2E] text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/35">
                                            <x-heroicon-o-check-badge class="w-4 h-4" />
                                            <span>Verifikasi</span>
                                        </button>
                                    </form>
                                @endif

                                @if ($p->status === 'Diverifikasi' && auth()->user()->role === 'pimpinan')
                                    <form method="POST" action="{{ route('pengajuan.setujui', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/35">
                                            <x-heroicon-o-check-circle class="w-4 h-4" />
                                            <span>Setujui</span>
                                        </button>
                                    </form>
                                    <button type="button"
                                        class="table-btn-action delete"
                                        aria-label="Tolak pengajuan #{{ $p->pengajuan_id }}"
                                        title="Tolak Pengajuan"
                                        @click="bukaTolakModal({{ $p->pengajuan_id }})">
                                        <x-heroicon-o-x-mark class="w-4 h-4" />
                                    </button>
                                @endif

                                @if ($p->status === 'Disetujui' && in_array(auth()->user()->role, ['admin', 'teknisi']))
                                    <form method="POST" action="{{ route('pengajuan.proses', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-[#120F8B] text-white hover:bg-[#0A0E2E] text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/35">
                                            <x-heroicon-o-play class="w-4 h-4" />
                                            <span>Proses</span>
                                        </button>
                                    </form>
                                @endif

                                @if ($p->status === 'Diproses' && in_array(auth()->user()->role, ['admin', 'teknisi']))
                                    <form method="POST" action="{{ route('pengajuan.selesai', $p) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="min-h-[36px] px-3 py-1.5 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/35">
                                            <x-heroicon-o-check class="w-4 h-4" />
                                            <span>Selesai</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 px-4 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F7F8F9] border border-[#DEE2E7] flex items-center justify-center mx-auto text-[#495465] mb-3">
                                <x-heroicon-o-document-text class="w-6 h-6" />
                            </div>
                            <p class="text-sm font-semibold text-[#181B21]">Tidak ada pengajuan ditemukan</p>
                            <p class="text-xs text-[#495465] mt-1">Belum ada pengajuan dengan filter status atau jenis yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $pengajuan->links() }}
    </div>
</div>
