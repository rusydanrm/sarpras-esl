@php
    $modalTarget = old('_modal');
    $oldEditUser = ($errors->any() && $modalTarget === 'edit') ? [
        'user_id' => old('_edit_id'),
        'nama' => old('nama'),
        'email' => old('email'),
        'role' => old('role'),
        'status' => old('status', 'aktif'),
    ] : null;
    $oldTambahUser = ($errors->any() && $modalTarget === 'tambah') ? [
        'nama' => old('nama'),
        'email' => old('email'),
        'role' => old('role'),
    ] : [];
@endphp
<x-layouts.app title="Kelola Pengguna">
    <div x-data="{
        modalOpen: {{ $errors->any() && in_array($modalTarget, ['tambah', 'edit']) ? 'true' : 'false' }},
        editData: {{ Illuminate\Support\Js::from($oldEditUser) }},
        fallback: {{ Illuminate\Support\Js::from($oldTambahUser) }},
        editUser(user) {
            this.editData = user;
            this.modalOpen = true;
        },
        tambahUser() {
            this.editData = null;
            this.fallback = {};
            this.modalOpen = true;
        },
        pilihStatus(status) {
            document.getElementById('selectStatus').value = status;
            this.terapkanFilter();
        },
        async terapkanFilter() {
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form)).toString();
            const url = '{{ route('pengguna.index') }}?' + params;
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            document.getElementById('tabelWrapper').innerHTML = await res.text();
            window.history.replaceState({}, '', url);
        },
        resetFilter() {
            document.getElementById('inputCari').value = '';
            document.getElementById('selectStatus').value = '';
            document.getElementById('selectRole').value = '';
            this.terapkanFilter();
        },
        handleTableClick(e) {
            const link = e.target.closest('#tabelWrapper a.page-link, #tabelWrapper nav a');
            if (link && link.href) {
                e.preventDefault();
                fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('tabelWrapper').innerHTML = html;
                        window.history.replaceState({}, '', link.href);
                    });
            }
        }
    }" @click="handleTableClick($event)">

        <!-- Page Header ala Spark Admin -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="text-2xl font-bold tracking-tight text-[#0A0E2E]">Kelola Pengguna</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <x-ui.button type="button" variant="primary" size="md" @click="tambahUser()">
                    <x-heroicon-o-plus class="w-4 h-4 stroke-2" />
                    <span>Tambah Pengguna</span>
                </x-ui.button>
            </div>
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

        <!-- 4 Bento Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Card 1: Total Pengguna -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Total Pengguna</span>
                    <span class="w-8 h-8 rounded-xl bg-[#0A0E2E]/5 border border-[#DEE2E7] flex items-center justify-center text-[#0A0E2E]">
                        <x-heroicon-o-users class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#0A0E2E] tracking-tight tabular-nums">
                    {{ $totalPengguna }} <span class="text-sm font-semibold text-[#495465]">Akun</span>
                </div>
            </div>

            <!-- Card 2: Menunggu Persetujuan (Interaktif Filter) -->
            <button type="button" @click="pilihStatus('pending')"
                class="text-left rounded-2xl border p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/40
                {{ $jumlahPending > 0 ? 'bg-amber-50/60 border-amber-300 hover:bg-amber-50' : 'bg-white border-[#DEE2E7] hover:border-slate-300' }}">
                <div class="flex items-center justify-between w-full mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Menunggu Persetujuan</span>
                    <span class="w-8 h-8 rounded-xl flex items-center justify-center
                        {{ $jumlahPending > 0 ? 'bg-amber-100 text-amber-700' : 'bg-[#0A0E2E]/5 text-[#0A0E2E]' }}">
                        <x-heroicon-o-clock class="w-4 h-4" />
                    </span>
                </div>
                <div class="flex items-baseline justify-between w-full gap-2">
                    <div class="text-2xl font-extrabold tracking-tight tabular-nums {{ $jumlahPending > 0 ? 'text-amber-700' : 'text-[#0A0E2E]' }}">
                        {{ $jumlahPending }} <span class="text-sm font-semibold text-[#495465]">Akun</span>
                    </div>
                    @if ($jumlahPending > 0)
                        <span class="text-xs font-bold text-amber-800 underline">Tinjau</span>
                    @endif
                </div>
            </button>

            <!-- Card 3: Akun Aktif -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Akun Aktif</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700">
                        <x-heroicon-o-check-circle class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 tracking-tight tabular-nums">
                    {{ $totalAktif }} <span class="text-sm font-semibold text-[#495465]">Akun</span>
                </div>
            </div>

            <!-- Card 4: Dosen & Tendik -->
            <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 shadow-[0_2px_12px_rgba(10,14,46,0.03)] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-[#495465]">Dosen & Tendik</span>
                    <span class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-700">
                        <x-heroicon-o-academic-cap class="w-4 h-4" />
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#0A0E2E] tracking-tight tabular-nums">
                    {{ $roleCounts['dosen_tendik'] ?? 0 }} <span class="text-sm font-semibold text-[#495465]">Akun</span>
                </div>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="bg-white rounded-2xl border border-[#DEE2E7] p-4 sm:p-5 mb-5 shadow-sm">
            <form id="filterForm" method="GET" @submit.prevent class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center gap-3">
                <!-- Search Input Box -->
                <div class="relative sm:col-span-2 lg:flex-1 lg:min-w-[240px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#495465]">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <input type="text" name="cari" id="inputCari" value="{{ request('cari') }}"
                        placeholder="Cari nama atau email pengguna..."
                        aria-label="Cari nama atau email pengguna"
                        x-on:input.debounce.400ms="terapkanFilter()"
                        class="w-full pl-9 pr-3.5 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B]" />
                </div>

                <!-- Filter Status -->
                <div class="lg:w-52">
                    <select name="status" id="selectStatus" aria-label="Filter status akun pengguna" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Status ({{ $totalPengguna }})</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu Persetujuan ({{ $jumlahPending }})</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>Aktif ({{ $totalAktif }})</option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif ({{ $totalNonaktif }})</option>
                    </select>
                </div>

                <!-- Filter Role -->
                <div class="lg:w-44">
                    <select name="role" id="selectRole" aria-label="Filter role pengguna" x-on:change="terapkanFilter()"
                        class="w-full px-3 py-2.5 min-h-[42px] bg-white border border-[#DEE2E7] rounded-xl text-base sm:text-sm text-[#181B21] transition-colors focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] cursor-pointer">
                        <option value="">Semua Role</option>
                        @foreach (['admin', 'dosen_tendik', 'teknisi', 'pimpinan'] as $r)
                            <option value="{{ $r }}" @selected(request('role') === $r)>
                                {{ ucfirst(str_replace('_', '/', $r)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Button -->
                <x-ui.button type="button" variant="outline" size="sm" class="min-h-[42px]" @click="resetFilter()">
                    <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </x-ui.button>
            </form>
        </div>

        <!-- Tabel Data AJAX Wrapper -->
        <div id="tabelWrapper" aria-live="polite">
            @include('pengguna._table', ['pengguna' => $pengguna])
        </div>

        <!-- Modal Tambah / Edit Pengguna -->
        <x-ui.modal open="modalOpen"
            titleExpr="editData ? (editData.status === 'pending' ? 'Tinjau & Setujui Akun' : 'Edit Data Pengguna') : 'Tambah Pengguna Baru'"
            maxWidth="lg">
            <form method="POST" :action="editData ? `/pengguna/${editData.user_id}` : '{{ route('pengguna.store') }}'">
                @csrf
                <input type="hidden" name="_modal" :value="editData ? 'edit' : 'tambah'">
                <input type="hidden" name="_edit_id" :value="editData?.user_id ?? ''">
                <template x-if="editData"><input type="hidden" name="_method" value="PUT"></template>

                <div class="space-y-5">
                    <!-- Section 1: Identitas Akun -->
                    <div class="space-y-3.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#120F8B]">1. Kredensial & Identitas Akun</h3>

                        <div>
                            <x-ui.input label="Nama Lengkap" name="nama" autocomplete="off"
                                x-bind:value="editData ? (editData.nama ?? '') : (fallback.nama ?? '')"
                                placeholder="Masukkan nama lengkap beserta gelar..." required />
                        </div>

                        <div>
                            <x-ui.input label="Alamat Email" type="email" name="email" autocomplete="off"
                                x-bind:value="editData ? (editData.email ?? '') : (fallback.email ?? '')"
                                placeholder="nama@apps.ipb.ac.id" required />
                        </div>

                        <template x-if="!editData">
                            <div>
                                <x-ui.input label="Kata Sandi Awal" type="password" name="password" minlength="8" autocomplete="new-password"
                                    placeholder="Minimal 8 karakter..." required />
                                <p class="text-xs text-[#495465] mt-1">Pengguna dapat mengubah kata sandi mandiri di menu Profil.</p>
                            </div>
                        </template>
                    </div>

                    <!-- Section 2: Penugasan Hak Akses Peran -->
                    <div class="pt-4 border-t border-[#DEE2E7] space-y-3.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#120F8B]">2. Penugasan & Hak Akses Peran</h3>

                        <div>
                            <x-ui.select label="Hak Akses (Role)" name="role"
                                x-bind:value="editData ? (editData.role ?? '') : (fallback.role ?? '')" required>
                                <option value="">- Pilih Role Sistem -</option>
                                <option value="admin">Admin (Akses Penuh Seluruh Modul)</option>
                                <option value="dosen_tendik">Dosen / Tendik (Koordinator Ruangan & Pemohon)</option>
                                <option value="teknisi">Teknisi (Catat Servis & Pemeliharaan)</option>
                                <option value="pimpinan">Pimpinan (Persetujuan Tahap-2 & Monitoring)</option>
                            </x-ui.select>
                        </div>

                        <template x-if="editData">
                            <div>
                                <x-ui.select label="Status Akun" name="status"
                                    x-bind:value="editData?.status ?? 'aktif'" required>
                                    <option value="pending">Pending (Menunggu Persetujuan)</option>
                                    <option value="aktif">Aktif (Bisa Login & Mengakses Sistem)</option>
                                    <option value="nonaktif">Nonaktif (Akses Login Ditangguhkan)</option>
                                </x-ui.select>
                            </div>
                        </template>
                        <template x-if="!editData">
                            <input type="hidden" name="status" value="aktif">
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 mt-5 border-t border-[#DEE2E7]">
                    <x-ui.button type="button" variant="outline" @click="modalOpen = false">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Data Pengguna</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

    </div>
</x-layouts.app>