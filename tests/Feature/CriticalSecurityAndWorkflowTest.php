<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Gedung;
use App\Models\Peminjaman;
use App\Models\Pengajuan;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CriticalSecurityAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function buatRuangan(): Ruangan
    {
        $gedung = Gedung::create(['nama_gedung' => 'Gedung FEM']);

        return Ruangan::create([
            'gedung_id' => $gedung->gedung_id,
            'kode_ruang' => 'R101',
            'nama_ruang' => 'Ruang Sidang ESL',
            'lantai' => 1,
            'panjang_m' => 10,
            'lebar_m' => 8,
        ]);
    }

    public function test_teknisi_dapat_melihat_dan_memproses_pengajuan_disetujui_milik_dosen(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);
        $teknisi = User::factory()->create(['role' => 'teknisi', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();

        $barang = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'AC Split',
            'harga_satuan' => 5000000,
            'jumlah' => 1,
            'kondisi_baik' => 0,
            'kondisi_rusak_ringan' => 1,
            'kondisi_rusak_berat' => 0,
        ]);

        $pengajuanDisetujui = Pengajuan::create([
            'user_id' => $dosen->user_id,
            'barang_id' => $barang->barang_id,
            'jenis_pengajuan' => 'Perbaikan',
            'deskripsi' => 'AC tidak dingin',
            'status' => 'Disetujui',
        ]);

        $pengajuanDiajukan = Pengajuan::create([
            'user_id' => $dosen->user_id,
            'barang_id' => $barang->barang_id,
            'jenis_pengajuan' => 'Perbaikan',
            'deskripsi' => 'Belum diverifikasi',
            'status' => 'Diajukan',
        ]);

        $this->actingAs($teknisi)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('AC tidak dingin')
            ->assertDontSee('Belum diverifikasi');

        $this->actingAs($teknisi)
            ->patch(route('pengajuan.proses', $pengajuanDisetujui))
            ->assertRedirect();

        $this->assertSame('Diproses', $pengajuanDisetujui->fresh()->status);

        $this->actingAs($teknisi)
            ->patch(route('pengajuan.selesai', $pengajuanDisetujui))
            ->assertRedirect();

        $this->assertSame('Selesai', $pengajuanDisetujui->fresh()->status);
    }

    public function test_peminjaman_menolak_persetujuan_bentrok_tetapi_mengizinkan_jadwal_berurutan(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $dosenA = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);
        $dosenB = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();

        $mulai = now()->addDays(2)->setTime(10, 0);
        $selesai = now()->addDays(2)->setTime(12, 0);

        $bookingA = Peminjaman::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'jenis_peminjaman' => 'Ruangan',
            'user_id' => $dosenA->user_id,
            'status' => 'Diajukan',
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'keterangan' => 'Rapat A',
        ]);

        $bookingB = Peminjaman::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'jenis_peminjaman' => 'Ruangan',
            'user_id' => $dosenB->user_id,
            'status' => 'Diajukan',
            'tanggal_mulai' => $mulai->copy()->addHour(),
            'tanggal_selesai' => $selesai->copy()->addHour(),
            'keterangan' => 'Rapat B Bentrok',
        ]);

        // Setujui A -> berhasil
        $this->actingAs($admin)
            ->patch(route('peminjaman.setujui', $bookingA))
            ->assertSessionHasNoErrors();
        $this->assertSame('Disetujui', $bookingA->fresh()->status);

        // Setujui B yang tumpang tindih -> harus ditolak dengan error
        $this->actingAs($admin)
            ->patch(route('peminjaman.setujui', $bookingB))
            ->assertSessionHasErrors('umum');
        $this->assertSame('Diajukan', $bookingB->fresh()->status);

        // Booking berurutan persis (12:00 - 14:00) -> harus diizinkan
        $this->actingAs($dosenB)
            ->post(route('peminjaman.store'), [
                'jenis_peminjaman' => 'Ruangan',
                'ruangan_id' => $ruangan->ruangan_id,
                'tanggal_mulai' => $selesai->format('Y-m-d\TH:i'),
                'tanggal_selesai' => $selesai->copy()->addHours(2)->format('Y-m-d\TH:i'),
                'keterangan' => 'Rapat C Berurutan',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Ruang Sidang ESL', $bookingA->fresh()->toArray()['nama_objek']);
    }

    public function test_admin_tidak_bisa_downgrade_role_sendiri_dan_hapus_user_berelasi_tidak_500(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $dosen = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);

        Pengajuan::create([
            'user_id' => $dosen->user_id,
            'jenis_pengajuan' => 'Pengadaan',
            'deskripsi' => 'Printer baru',
            'status' => 'Diajukan',
        ]);

        // Admin mencoba ubah role dirinya sendiri menjadi dosen_tendik -> ditolak
        $this->actingAs($admin)
            ->put(route('pengguna.update', $admin), [
                'nama' => $admin->nama,
                'email' => $admin->email,
                'role' => 'dosen_tendik',
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('status');
        $this->assertSame('admin', $admin->fresh()->role);

        // Hapus user yang masih punya Pengajuan -> error validasi ramah, bukan 500
        $this->actingAs($admin)
            ->delete(route('pengguna.destroy', $dosen))
            ->assertSessionHasErrors('umum');
        $this->assertNotNull($dosen->fresh());
    }

    public function test_akun_pending_atau_nonaktif_diblokir_dari_profile_dan_admin_tidak_bisa_hapus_diri(): void
    {
        $pending = User::factory()->create(['role' => null, 'status' => 'pending']);
        $nonaktif = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'nonaktif']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);

        $this->actingAs($pending)
            ->get(route('profile.edit'))
            ->assertRedirect(route('menunggu-persetujuan'));

        $this->actingAs($nonaktif)
            ->get(route('profile.edit'))
            ->assertRedirect(route('menunggu-persetujuan'));

        $this->actingAs($nonaktif)
            ->get(route('menunggu-persetujuan'))
            ->assertOk()
            ->assertSee('Akses Akun Dinonaktifkan');

        $this->actingAs($admin)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertForbidden();
    }

    public function test_pimpinan_diblokir_submit_pengajuan_dan_peminjaman_serta_izin_halaman_detail_barang(): void
    {
        $pimpinan = User::factory()->create(['role' => 'pimpinan', 'status' => 'aktif']);
        $dosenBukanKoord = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();
        $barang = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'Proyektor Lab',
            'harga_satuan' => 7000000,
            'jumlah' => 1,
            'kondisi_baik' => 1,
            'kondisi_rusak_ringan' => 0,
            'kondisi_rusak_berat' => 0,
        ]);

        $this->actingAs($pimpinan)
            ->post(route('pengajuan.store'), [
                'jenis_pengajuan' => 'Pengadaan',
                'deskripsi' => 'Tes',
            ])
            ->assertForbidden();

        $this->actingAs($pimpinan)
            ->post(route('peminjaman.store'), [
                'jenis_peminjaman' => 'Ruangan',
                'ruangan_id' => $ruangan->ruangan_id,
                'tanggal_mulai' => now()->addDay()->format('Y-m-d\TH:i'),
                'tanggal_selesai' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'keterangan' => 'Tes',
            ])
            ->assertForbidden();

        $this->actingAs($dosenBukanKoord)
            ->get(route('rekomendasi.show', $barang))
            ->assertOk()
            ->assertDontSee('Catat Servis')
            ->assertDontSee('<span>Edit Data</span>', false)
            ->assertDontSee('Edit Data Barang');

        // Jika dosen adalah koordinator ruangan terkait, Edit Data tampil, Catat Servis tetap tidak
        $ruangan->koordinator()->attach($dosenBukanKoord->user_id);
        $this->actingAs($dosenBukanKoord)
            ->get(route('rekomendasi.show', $barang))
            ->assertOk()
            ->assertDontSee('Catat Servis')
            ->assertSee('<span>Edit Data</span>', false);
    }

    public function test_validasi_gagal_modal_edit_tetap_mempertahankan_target_edit_dan_old_input(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();
        $barang = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'Meja Rapat',
            'harga_satuan' => 1500000,
            'jumlah' => 2,
            'kondisi_baik' => 2,
            'kondisi_rusak_ringan' => 0,
            'kondisi_rusak_berat' => 0,
        ]);

        // Gagal validasi saat edit barang (total kondisi 0) harus membuka modal edit dengan _edit_id & old input
        $response = $this->actingAs($admin)
            ->from(route('barang.index'))
            ->followingRedirects()
            ->put(route('barang.update', $barang), [
                '_modal' => 'edit',
                '_edit_id' => $barang->barang_id,
                'nama_barang' => 'Meja Rapat Revisi',
                'harga_satuan' => 1500000,
                'kondisi_baik' => 0,
                'kondisi_rusak_ringan' => 0,
                'kondisi_rusak_berat' => 0,
            ]);

        $response->assertOk()
            ->assertSee('modalOpen: true', false)
            ->assertSee('tambahOpen: false', false)
            ->assertSee('Meja Rapat Revisi');
    }
}
