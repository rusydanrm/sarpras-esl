<x-layouts.app title="Profil Akun">
    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#181B21]">Profil &amp; Pengaturan Akun</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#DEE2E7] rounded-xl text-xs font-semibold text-[#181B21] shadow-sm">
                    <span class="w-2 h-2 rounded-full {{ $user->status === 'aktif' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    <span>Status Akun: <strong class="{{ $user->status === 'aktif' ? 'text-emerald-700' : 'text-amber-700' }} capitalize">{{ $user->status }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if (session('status') === 'profile-updated')
            <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">Informasi profil Anda berhasil diperbarui.</div>
            </div>
        @endif
        @if (session('status') === 'password-updated')
            <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-sm text-emerald-800 shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div class="font-medium flex-1">Kata sandi akun Anda berhasil diperbarui.</div>
            </div>
        @endif

        <!-- Main Layout: 2 Kolom Grid ala Spark Admin -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Kiri: Hero Identitas Akun & Tips Keamanan -->
            <div class="space-y-6">
                <!-- Hero Identity Card -->
                <div class="bg-white rounded-2xl border border-[#DEE2E7] p-6 shadow-sm text-center flex flex-col items-center">
                    @php
                        $initial = strtoupper(mb_substr($user->nama, 0, 1));
                    @endphp
                    <div class="w-20 h-20 rounded-2xl bg-[#0A0E2E] text-[#ffa916] border-2 border-[#ffa916]/30 text-2xl font-black flex items-center justify-center shadow-md mb-3.5">
                        {{ $initial }}
                    </div>

                    <h2 class="text-base font-bold text-[#0A0E2E]">{{ $user->nama }}</h2>
                    <p class="text-xs text-[#495465] font-medium mt-0.5">{{ $user->email }}</p>

                    <!-- Role Badge -->
                    <div class="mt-3">
                        @if ($user->role === 'admin')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#0A0E2E] text-[#ffa916] shadow-sm">
                                <x-heroicon-o-shield-check class="w-4 h-4" /> Admin Departemen
                            </span>
                        @elseif ($user->role === 'dosen_tendik')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <x-heroicon-o-academic-cap class="w-4 h-4" /> Dosen / Tendik
                            </span>
                        @elseif ($user->role === 'teknisi')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#120F8B]/10 text-[#120F8B] border border-[#120F8B]/20">
                                <x-heroicon-o-wrench-screwdriver class="w-4 h-4" /> Tim Teknisi
                            </span>
                        @elseif ($user->role === 'pimpinan')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <x-heroicon-o-briefcase class="w-4 h-4" /> Pimpinan ESL
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-dashed border-amber-300">
                                Belum Ada Peran
                            </span>
                        @endif
                    </div>

                    <!-- Divider -->
                    <div class="w-full h-px bg-[#E9EFEF] my-5"></div>

                    <!-- Detail Metadata List -->
                    <div class="w-full space-y-3 text-left">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#495465] font-medium">Departemen:</span>
                            <span class="font-bold text-[#0A0E2E] text-right">ESL IPB</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#495465] font-medium">Bergabung:</span>
                            <span class="font-semibold text-[#0A0E2E]">{{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '-' }}</span>
                        </div>
                    </div>

                    <!-- Ruangan yang Dikoordinasi (Khusus Dosen / Tendik) -->
                    @if ($user->ruanganDikelola->count() > 0)
                        <div class="w-full h-px bg-[#E9EFEF] my-4"></div>
                        <div class="w-full text-left">
                            <div class="text-xs font-bold text-[#495465] uppercase tracking-wider mb-2 flex items-center justify-between">
                                <span>Ruangan Koordinasi</span>
                                <span class="bg-[#F4F6F5] px-1.5 py-0.5 rounded text-[#0A0E2E] font-bold text-xs">{{ $user->ruanganDikelola->count() }}</span>
                            </div>
                            <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1">
                                @foreach ($user->ruanganDikelola as $rg)
                                    <a href="{{ route('ruangan.show', $rg) }}" 
                                        class="block p-2 rounded-xl bg-[#F8FAF9] hover:bg-[#F4F6F5] border border-[#DEE2E7] transition-colors text-xs">
                                        <div class="font-bold text-[#0A0E2E] truncate">{{ $rg->nama_ruang }}</div>
                                        <div class="text-xs text-[#495465] truncate">{{ $rg->gedung?->nama_gedung ?? '-' }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Form Edit Data Diri & Ganti Password -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Card 1: Informasi Data Diri -->
                <div class="bg-white rounded-2xl border border-[#DEE2E7] p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-[#DEE2E7]">
                        <div class="w-9 h-9 rounded-xl bg-[#120F8B]/10 text-[#120F8B] flex items-center justify-center shrink-0">
                            <x-heroicon-o-identification class="w-5 h-5" />
                        </div>
                        <h2 class="text-sm sm:text-base font-bold text-[#181B21]">Informasi Profil &amp; Data Diri</h2>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('patch')

                        <x-ui.input id="inputNama" label="Nama Lengkap & Gelar" name="nama"
                            value="{{ old('nama', $user->nama) }}" autocomplete="name" required
                            :error="$errors->first('nama')" />

                        <x-ui.input id="inputEmail" type="email" label="Alamat Email Akun" name="email"
                            value="{{ old('email', $user->email) }}" autocomplete="email" spellcheck="false" required
                            :error="$errors->first('email')" />

                        <div class="flex items-center justify-end pt-4 border-t border-[#DEE2E7]">
                            <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                                <x-heroicon-o-check class="w-4 h-4 stroke-2" />
                                <span>Simpan Perubahan Profil</span>
                            </x-ui.button>
                        </div>
                    </form>
                </div>

                <!-- Card 2: Pembaruan Kata Sandi -->
                <div class="bg-white rounded-2xl border border-[#DEE2E7] p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-[#DEE2E7]">
                        <div class="w-9 h-9 rounded-xl bg-[#120F8B]/10 text-[#120F8B] flex items-center justify-center shrink-0">
                            <x-heroicon-o-key class="w-5 h-5" />
                        </div>
                        <h2 class="text-sm sm:text-base font-bold text-[#181B21]">Pembaruan Kata Sandi</h2>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('put')

                        <x-ui.input type="password" id="current_password" label="Kata Sandi Saat Ini" name="current_password"
                            placeholder="Masukkan kata sandi lama Anda…" required autocomplete="current-password"
                            :error="$errors->updatePassword->first('current_password')" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <x-ui.input type="password" id="password" label="Kata Sandi Baru" name="password" minlength="8"
                                placeholder="Minimal 8 karakter…" required autocomplete="new-password"
                                :error="$errors->updatePassword->first('password')" />

                            <x-ui.input type="password" id="password_confirmation" label="Konfirmasi Kata Sandi Baru" name="password_confirmation" minlength="8"
                                placeholder="Ulangi kata sandi baru…" required autocomplete="new-password"
                                :error="$errors->updatePassword->first('password_confirmation')" />
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-[#DEE2E7]">
                            <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                                <x-heroicon-o-lock-closed class="w-4 h-4" />
                                <span>Perbarui Kata Sandi</span>
                            </x-ui.button>
                        </div>
                    </form>
                </div>

                <!-- Card 3: Zona Bahaya / Hapus Akun (Khusus Non-Admin Utama) -->
                @if ($user->role !== 'admin')
                    <div class="bg-red-50/40 rounded-2xl border border-red-200 p-5 sm:p-6 shadow-sm"
                        x-data="{ confirmDeleteOpen: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
                        <div class="flex items-center gap-3 pb-3 mb-3 border-b border-red-200/70">
                            <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-base font-bold text-red-900">Hapus Akun Pengguna</h2>
                                <p class="text-xs text-red-700">Penghapusan akun bersifat permanen dan tidak dapat dipulihkan</p>
                            </div>
                        </div>

                        <p class="text-xs text-red-900/90 leading-relaxed mb-4">
                            Jika Anda menghapus akun, seluruh data sesi dan hak akses personal Anda di portal Sarpras ESL akan ditutup permanen. Pastikan Anda telah menyelesaikan seluruh pengajuan atau peminjaman yang tertaut.
                        </p>

                        <x-ui.button type="button" variant="danger" size="sm" @click="confirmDeleteOpen = true">
                            <x-heroicon-o-trash class="w-4 h-4" />
                            <span>Hapus Akun Saya</span>
                        </x-ui.button>

                        <!-- Modal Konfirmasi Hapus Akun -->
                        <x-ui.modal open="confirmDeleteOpen" title="Konfirmasi Hapus Akun" subtitle="Tindakan ini permanen dan tidak dapat dibatalkan" maxWidth="md">
                            <form method="POST" action="{{ route('profile.destroy') }}">
                                @csrf
                                @method('delete')

                                <p class="text-xs text-[#495465] leading-relaxed mb-4">
                                    Masukkan kata sandi Anda saat ini untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.
                                </p>

                                <x-ui.input type="password" id="delete_password" label="Kata Sandi Pengguna" name="password"
                                    placeholder="Ketikkan kata sandi Anda…" autocomplete="current-password" required
                                    :error="$errors->userDeletion->first('password')" />

                                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-4 mt-5 border-t border-[#DEE2E7]">
                                    <x-ui.button type="button" variant="outline" size="sm" @click="confirmDeleteOpen = false">
                                        Batal
                                    </x-ui.button>
                                    <x-ui.button type="submit" variant="danger" size="sm">
                                        Ya, Hapus Akun Permanen
                                    </x-ui.button>
                                </div>
                            </form>
                        </x-ui.modal>
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-layouts.app>
