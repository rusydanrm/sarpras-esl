<x-layouts.app title="Smart Impor Data Barang">
    <div x-data="{
        mode: '{{ old('_modal') === 'tempel' ? 'tempel' : 'file' }}',
        fileName: '',
        fileSize: '',
        isDragging: false,
        pastedText: {{ Illuminate\Support\Js::from(old('_modal') === 'tempel' ? old('data_tempel', '') : '') }},
        get rowCount() {
            if (!this.pastedText.trim()) return 0;
            return this.pastedText.trim().split('\n').filter(line => line.trim().length > 0).length;
        },
        handleFileSelect(e) {
            const file = e.target.files[0];
            if (file) {
                this.fileName = file.name;
                this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
            } else {
                this.fileName = '';
                this.fileSize = '';
            }
        },
        handleDrop(e) {
            this.isDragging = false;
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                const file = e.dataTransfer.files[0];
                this.$refs.fileInput.files = e.dataTransfer.files;
                this.fileName = file.name;
                this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
            }
        }
    }">

        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Smart Impor Excel</h1>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
                <div class="text-xs text-red-800 space-y-1">
                    <div class="font-bold text-sm">Gagal Melakukan Impor:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div role="status" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="text-xs font-semibold text-emerald-900">{{ session('success') }}</div>
            </div>
        @endif

        <!-- Mode Selector Segmented Tabs (Responsive Mobile-Desktop) -->
        <div role="tablist" aria-label="Pilih metode impor" class="bg-white border border-[#DEE2E7] p-1.5 rounded-2xl grid grid-cols-1 sm:inline-grid sm:grid-cols-2 gap-1.5 shadow-sm mb-6 w-full sm:w-auto">
            <button type="button" role="tab" :aria-selected="(mode === 'file').toString()" @click="mode = 'file'"
                :class="mode === 'file' ? 'bg-[#0A0E2E] text-white shadow-sm font-bold' : 'text-[#495465] hover:text-[#181B21] font-medium'"
                class="px-4 py-2.5 min-h-[42px] rounded-xl text-xs flex items-center justify-center sm:justify-start gap-2 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <span :class="mode === 'file' ? 'text-[#ffa916]' : 'text-[#495465]'">
                    <x-heroicon-o-arrow-up-tray class="w-4 h-4" />
                </span>
                <span>Unggah Berkas Spreadsheet (.xlsx)</span>
            </button>
            <button type="button" role="tab" :aria-selected="(mode === 'tempel').toString()" @click="mode = 'tempel'"
                :class="mode === 'tempel' ? 'bg-[#0A0E2E] text-white shadow-sm font-bold' : 'text-[#495465] hover:text-[#181B21] font-medium'"
                class="px-4 py-2.5 min-h-[42px] rounded-xl text-xs flex items-center justify-center sm:justify-start gap-2 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <span :class="mode === 'tempel' ? 'text-[#ffa916]' : 'text-[#495465]'">
                    <x-heroicon-o-clipboard-document-list class="w-4 h-4" />
                </span>
                <span>Tempel Langsung dari Clipboard Excel</span>
            </button>
        </div>

        <!-- MODE 1: UNGGAH BERKAS EXCEL -->
        <div x-show="mode === 'file'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
            <div class="bg-white border border-[#DEE2E7] rounded-2xl p-5 sm:p-6 md:p-8 shadow-sm">
                <div class="max-w-2xl mx-auto">
                    <!-- Informative Banner -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-[#1D6F42]/10 text-[#1D6F42] flex items-center justify-center font-bold text-sm shrink-0">
                                XLS
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#181B21]">Gunakan Berkas Excel Sesuai Format</div>
                                <div class="text-xs text-[#495465]">Pastikan susunan kolom atau gunakan templat resmi yang telah disediakan</div>
                            </div>
                        </div>
                        <x-ui.button href="{{ route('impor.template') }}" variant="excel" size="sm" class="w-full sm:w-auto shrink-0">
                            <x-heroicon-o-arrow-down-tray class="w-3.5 h-3.5" />
                            <span>Unduh Templat</span>
                        </x-ui.button>
                    </div>

                    <!-- Upload Form -->
                    <form method="POST" action="{{ route('impor.preview') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Drag and Drop Dropzone -->
                        <div class="relative border-2 border-dashed rounded-2xl p-8 sm:p-12 text-center transition-colors focus-within:ring-2 focus-within:ring-[#120F8B] focus-within:border-[#120F8B]"
                            :class="isDragging ? 'border-[#ffa916] bg-[#ffa916]/5' : 'border-[#DEE2E7] hover:border-[#120F8B] bg-[#F7F8F9]/60'"
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop($event)">
                            
                            <input type="file" name="file" accept=".xlsx,.xls" required
                                aria-label="Pilih berkas Excel (.xlsx atau .xls)"
                                x-ref="fileInput"
                                @change="handleFileSelect($event)"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                            <!-- Visual State: Not Selected -->
                            <div x-show="!fileName" class="space-y-3 pointer-events-none">
                                <div class="w-14 h-14 rounded-2xl bg-[#0A0E2E] text-[#ffa916] flex items-center justify-center mx-auto shadow-sm">
                                    <x-heroicon-o-cloud-arrow-up class="w-7 h-7" />
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-[#0A0E2E]">Seret & Jatuhkan berkas Excel di sini</div>
                                    <div class="text-xs text-[#495465] mt-1">atau <span class="text-[#120F8B] font-semibold underline cursor-pointer">Pilih berkas dari komputer</span></div>
                                </div>
                                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white border border-[#DEE2E7] text-xs text-[#495465] font-semibold">
                                    <span>Format: .XLSX, .XLS</span>
                                    <span>•</span>
                                    <span>Maksimal: 5 MB</span>
                                </div>
                            </div>

                            <!-- Visual State: File Selected -->
                            <div x-show="fileName" x-cloak class="space-y-3 pointer-events-none">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-500 text-white flex items-center justify-center mx-auto shadow-sm">
                                    <x-heroicon-o-document-check class="w-7 h-7" />
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-[#0A0E2E]" x-text="fileName"></div>
                                    <div class="text-xs text-[#495465] mt-0.5" x-text="fileSize"></div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                                    <x-heroicon-o-check class="w-3.5 h-3.5" /> Berkas Siap Diunggah
                                </span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6 flex justify-end">
                            <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                                <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                                <span>Unggah &amp; Buka Pratinjau</span>
                            </x-ui.button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODE 2: TEMPEL DARI CLIPBOARD EXCEL -->
        <div x-show="mode === 'tempel'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
            <div class="bg-white border border-[#DEE2E7] rounded-2xl p-5 sm:p-6 md:p-8 shadow-sm">
                
                <!-- Step by step visual instructions (Flattened, No 3-layer Nesting) -->
                <div class="pb-6 mb-6 border-b border-[#DEE2E7]">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-5 h-5 rounded-full bg-[#120F8B] text-white text-xs font-extrabold flex items-center justify-center">i</span>
                        <h2 class="text-xs font-bold text-[#181B21]">Panduan Tempel Data Langsung (Format DIR / DBR)</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-[#F7F8F9] p-3.5 rounded-xl border border-[#DEE2E7]">
                            <div class="text-xs font-bold text-[#B45309] mb-1">Langkah 1</div>
                            <div class="text-xs font-semibold text-[#181B21]">Pilih Ruangan Tujuan</div>
                            <div class="text-xs text-[#495465] mt-0.5">Tentukan ruangan tempat barang ditempatkan</div>
                        </div>
                        <div class="bg-[#F7F8F9] p-3.5 rounded-xl border border-[#DEE2E7]">
                            <div class="text-xs font-bold text-[#B45309] mb-1">Langkah 2</div>
                            <div class="text-xs font-semibold text-[#181B21]">Blok di Excel &amp; Salin</div>
                            <div class="text-xs text-[#495465] mt-0.5">Blok baris isi data (tanpa header), tekan <kbd class="px-1.5 py-0.5 bg-white border border-[#DEE2E7] rounded text-xs font-mono">Ctrl+C</kbd></div>
                        </div>
                        <div class="bg-[#F7F8F9] p-3.5 rounded-xl border border-[#DEE2E7]">
                            <div class="text-xs font-bold text-[#B45309] mb-1">Langkah 3</div>
                            <div class="text-xs font-semibold text-[#181B21]">Tempel (<em>Paste</em>) di Sini</div>
                            <div class="text-xs text-[#495465] mt-0.5">Klik area teks di bawah lalu tekan <kbd class="px-1.5 py-0.5 bg-white border border-[#DEE2E7] rounded text-xs font-mono">Ctrl+V</kbd></div>
                        </div>
                        <div class="bg-[#F7F8F9] p-3.5 rounded-xl border border-[#DEE2E7]">
                            <div class="text-xs font-bold text-[#B45309] mb-1">Langkah 4</div>
                            <div class="text-xs font-semibold text-[#181B21]">Periksa Pratinjau</div>
                            <div class="text-xs text-[#495465] mt-0.5">Sistem memetakan kolom dan kondisi B/RR/RB otomatis</div>
                        </div>
                    </div>

                    <!-- Column Legend Tag Pills -->
                    <div class="mt-4 flex flex-wrap items-center gap-1.5 text-xs text-[#495465]">
                        <span class="font-bold text-[#181B21]">Urutan Kolom DIR/DBR:</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Kode Barang</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Nama Barang</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">NUP</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Merek/Tipe</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Tahun</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Harga Satuan</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Jumlah</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Satuan</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Sumber Dana</span>
                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-800 rounded border border-emerald-200 font-semibold">B</span>
                        <span class="px-2 py-0.5 bg-amber-50 text-amber-800 rounded border border-amber-200 font-semibold">RR</span>
                        <span class="px-2 py-0.5 bg-red-50 text-red-800 rounded border border-red-200 font-semibold">RB</span>
                        <span class="px-2 py-0.5 bg-[#F7F8F9] rounded border border-[#DEE2E7]">Ket.</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('impor.tempel') }}">
                    @csrf
                    <input type="hidden" name="_modal" value="tempel">
                    
                    <!-- Ruangan Selector -->
                    <div class="mb-5 max-w-xl">
                        <x-ui.select label="Ruangan Tujuan Penempatan Barang" name="ruangan_id" required>
                            <option value="">-- Pilih Ruangan Inventaris --</option>
                            @foreach ($ruanganList as $r)
                                <option value="{{ $r->ruangan_id }}" @selected(old('_modal') === 'tempel' && old('ruangan_id') == $r->ruangan_id)>
                                    {{ $r->nama_ruang }} ({{ $r->gedung->nama_gedung ?? '-' }}) — Lantai {{ $r->lantai ?? '1' }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <!-- Textarea Clipboard -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="textareaTempelData" class="text-xs font-semibold text-[#181B21]">
                                Tempelkan Seluruh Baris Data Tabel di Sini <span class="text-[#EF4444] font-bold">*</span>
                            </label>
                            <span class="text-xs font-semibold text-[#495465] bg-[#F7F8F9] px-2.5 py-0.5 rounded-full border border-[#DEE2E7] tabular-nums">
                                <span x-text="rowCount" class="text-[#181B21] font-extrabold"></span> baris terdeteksi
                            </span>
                        </div>
                        <div class="relative">
                            <textarea id="textareaTempelData" name="data_tempel" rows="10" required
                                x-model="pastedText"
                                class="w-full bg-white border border-[#DEE2E7] rounded-xl px-4 py-3 text-base sm:text-xs font-mono text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors leading-relaxed"
                                placeholder="Klik di sini, lalu tekan Ctrl + V…"></textarea>
                        </div>
                        <div class="flex justify-end mt-1.5" x-show="pastedText">
                            <button type="button" @click="pastedText = ''" class="text-xs text-red-600 hover:underline font-semibold cursor-pointer">
                                Bersihkan Teks
                            </button>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="flex justify-end">
                        <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                            <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                            <span>Buka Pratinjau &amp; Validasi Data</span>
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Import Logs Section -->
        @if (isset($recentLogs) && count($recentLogs) > 0)
            <div class="mt-8 table-card-spark">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-[#DEE2E7]">
                    <x-heroicon-o-clock class="w-4 h-4 text-[#120F8B]" />
                    <h2 class="text-sm font-bold text-[#181B21]">Riwayat Impor Terakhir</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-spark-custom">
                        <thead>
                            <tr>
                                <th scope="col" class="text-left">Nama Berkas / Sumber</th>
                                <th scope="col" class="text-left">Pengunggah</th>
                                <th scope="col" class="text-left">Waktu</th>
                                <th scope="col" class="text-center">Data Sukses</th>
                                <th scope="col" class="text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentLogs as $log)
                                <tr>
                                    <td class="font-semibold text-[#181B21]">
                                        <div class="flex items-center gap-2">
                                            <x-heroicon-o-document-text class="w-4 h-4 text-[#1D6F42] shrink-0" />
                                            <span class="truncate max-w-xs">{{ $log->nama_file }}</span>
                                        </div>
                                    </td>
                                    <td class="text-[#495465] text-xs">
                                        {{ $log->user->nama ?? 'Sistem' }}
                                    </td>
                                    <td class="text-[#495465] text-xs whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($log->tanggal_upload)->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="text-center tabular-nums">
                                        <x-ui.badge variant="success">+{{ $log->jumlah_baris_sukses }} item</x-ui.badge>
                                    </td>
                                    <td class="text-right">
                                        @if ($log->status === 'sukses')
                                            <x-ui.badge variant="success" :dot="true">Sukses</x-ui.badge>
                                        @elseif ($log->status === 'sebagian')
                                            <x-ui.badge variant="warning" :dot="true">Sebagian</x-ui.badge>
                                        @else
                                            <x-ui.badge variant="danger" :dot="true">Gagal</x-ui.badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-layouts.app>