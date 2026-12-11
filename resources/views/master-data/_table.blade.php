<div class="table-card-spark">
    <div class="overflow-x-auto">
        <table class="table-spark-custom">
            <thead>
                <tr>
                    <th scope="col" class="text-center w-12">No</th>
                    <th scope="col" class="text-left">Nama {{ $konfig['label'] }}</th>
                    @if ($tab === 'gedung')
                        <th scope="col" class="text-center">Ruangan Terkait</th>
                    @elseif ($tab === 'jenis-barang')
                        <th scope="col" class="text-center">Masa Pakai Standar</th>
                        <th scope="col" class="text-center">Total Inventaris</th>
                    @elseif ($tab === 'vendor')
                        <th scope="col" class="text-left">Kontak</th>
                        <th scope="col" class="text-center">Riwayat Servis</th>
                    @elseif ($tab === 'unit-bagian')
                        <th scope="col" class="text-center">Pengguna Terkait</th>
                    @endif
                    <th scope="col" class="text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    @php
                        $nama = $item->{$konfig['kolom']};
                        $initial = strtoupper(mb_substr($nama, 0, 1));
                    @endphp
                    <tr>
                        <td class="text-center text-[#495465] text-xs font-semibold tabular-nums">
                            {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-xs font-bold text-[#0A0E2E] shrink-0">
                                    {{ $initial }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#0A0E2E] text-sm truncate max-w-xs" title="{{ $nama }}">
                                        {{ $nama }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        @if ($tab === 'gedung')
                            <td class="text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F6F5] text-[#0A0E2E] border border-[#DEE2E7] tabular-nums">
                                    <x-heroicon-o-building-office-2 class="w-3.5 h-3.5 text-[#495465]" />
                                    {{ $item->ruangan_count ?? 0 }} Ruangan
                                </span>
                            </td>
                        @elseif ($tab === 'jenis-barang')
                            <td class="text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80 tabular-nums">
                                    <x-heroicon-o-clock class="w-3.5 h-3.5" />
                                    {{ $item->masa_pakai_tahun ?? 5 }} Tahun
                                </span>
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F6F5] text-[#0A0E2E] border border-[#DEE2E7] tabular-nums">
                                    <x-heroicon-o-archive-box class="w-3.5 h-3.5 text-[#495465]" />
                                    {{ $item->barang_count ?? 0 }} Aset
                                </span>
                            </td>
                        @elseif ($tab === 'vendor')
                            <td class="text-left text-xs text-[#495465] tabular-nums">
                                {{ $item->kontak ?: '-' }}
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F6F5] text-[#0A0E2E] border border-[#DEE2E7] tabular-nums">
                                    <x-heroicon-o-wrench-screwdriver class="w-3.5 h-3.5 text-[#495465]" />
                                    {{ $item->pemeliharaan_count ?? 0 }} Servis
                                </span>
                            </td>
                        @elseif ($tab === 'unit-bagian')
                            <td class="text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F4F6F5] text-[#0A0E2E] border border-[#DEE2E7] tabular-nums">
                                    <x-heroicon-o-users class="w-3.5 h-3.5 text-[#495465]" />
                                    {{ $item->users_count ?? 0 }} Pengguna
                                </span>
                            </td>
                        @endif

                        <td class="text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <button type="button"
                                    @click="editMaster({{ Illuminate\Support\Js::from($item) }})"
                                    class="table-btn-action edit"
                                    aria-label="Edit {{ $nama }}"
                                    title="Edit {{ $konfig['label'] }}">
                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                </button>
                                <x-ui.confirm-delete-form
                                    action="{{ route('master-data.destroy', [$tab, $item->getKey()]) }}"
                                    title="Hapus {{ $konfig['label'] }}"
                                    ariaLabel="Hapus {{ $nama }}"
                                    message="Data '{{ $nama }}' akan dihapus permanen dari referensi sistem."
                                    buttonClass="table-btn-action delete">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                </x-ui.confirm-delete-form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array($tab, ['jenis-barang', 'vendor']) ? 5 : 4 }}" class="text-center py-12">
                            <div class="w-12 h-12 rounded-2xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#495465] mx-auto mb-3">
                                <x-heroicon-o-circle-stack class="w-6 h-6" />
                            </div>
                            <p class="font-bold text-sm text-[#0A0E2E]">Belum ada data {{ strtolower($konfig['label']) }}</p>
                            <p class="text-xs text-[#495465] mt-1">Gunakan tombol Tambah di atas untuk mendaftarkan data rujukan baru.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-4 sm:p-5 border-t border-[#DEE2E7] bg-white">
        {{ $data->links() }}
    </div>
</div>
