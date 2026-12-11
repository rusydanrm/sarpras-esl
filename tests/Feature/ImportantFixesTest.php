<?php

namespace Tests\Feature;

use App\Imports\BarangImport;
use App\Models\Barang;
use App\Models\Gedung;
use App\Models\JenisBarang;
use App\Models\Kendaraan;
use App\Models\Notifikasi;
use App\Models\Pemeliharaan;
use App\Models\Ruangan;
use App\Models\UnitBagian;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportantFixesTest extends TestCase
{
    use RefreshDatabase;

    private function buatRuangan(string $kode = 'R101', string $namaGedung = 'Gedung ESL'): Ruangan
    {
        $gedung = Gedung::create(['nama_gedung' => $namaGedung]);

        return Ruangan::create([
            'gedung_id' => $gedung->gedung_id,
            'kode_ruang' => $kode,
            'nama_ruang' => 'Ruang ' . $kode,
            'lantai' => 1,
            'panjang_m' => 10,
            'lebar_m' => 8,
        ]);
    }

    public function test_konfigurasi_timezone_aplikasi_adalah_asia_jakarta(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
    }

    public function test_cek_jadwal_pemeliharaan_tidak_duplikasi_jika_sudah_dibaca(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();

        $barang = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'AC Ruang Rapat',
            'harga_satuan' => 4500000,
            'jumlah' => 1,
            'kondisi_baik' => 1,
            'interval_pemeliharaan_bulan' => 3,
            'tanggal_pemeliharaan_terakhir' => now()->subMonths(4),
        ]);

        $this->artisan('cek:jadwal-pemeliharaan')->assertExitCode(0);

        $this->assertSame(1, Notifikasi::where('barang_id', $barang->barang_id)->where('user_id', $admin->user_id)->count());

        Notifikasi::where('barang_id', $barang->barang_id)->update(['sudah_dibaca' => true]);

        $this->artisan('cek:jadwal-pemeliharaan')->assertExitCode(0);

        $this->assertSame(1, Notifikasi::where('barang_id', $barang->barang_id)->where('user_id', $admin->user_id)->count());
    }

    public function test_pemeliharaan_store_default_teknisi_id_dan_tidak_menimpa_tanggal_lebih_baru(): void
    {
        $teknisi = User::factory()->create(['role' => 'teknisi', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan();

        $barang = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'Proyektor Kelas',
            'harga_satuan' => 6000000,
            'jumlah' => 1,
            'kondisi_baik' => 1,
            'tanggal_pemeliharaan_terakhir' => '2026-06-15',
        ]);

        // Input riwayat tanggal lama: tanggal_pemeliharaan_terakhir tidak boleh mundur
        $this->actingAs($teknisi)
            ->post(route('pemeliharaan.store'), [
                'barang_id' => $barang->barang_id,
                'tanggal_tindakan' => '2026-05-01',
                'jenis_tindakan' => 'Pemeliharaan Rutin',
                'biaya' => 150000,
            ])
            ->assertRedirect();

        $riwayat = Pemeliharaan::where('barang_id', $barang->barang_id)->firstOrFail();
        $this->assertSame($teknisi->user_id, $riwayat->teknisi_id);
        $this->assertSame('2026-06-15', $barang->fresh()->tanggal_pemeliharaan_terakhir->format('Y-m-d'));

        // Input riwayat tanggal lebih baru: tanggal_pemeliharaan_terakhir ikut diperbarui
        $this->actingAs($teknisi)
            ->post(route('pemeliharaan.store'), [
                'barang_id' => $barang->barang_id,
                'tanggal_tindakan' => '2026-07-01',
                'jenis_tindakan' => 'Penggantian',
                'biaya' => 500000,
            ])
            ->assertRedirect();

        $this->assertSame('2026-07-01', $barang->fresh()->tanggal_pemeliharaan_terakhir->format('Y-m-d'));
    }

    public function test_catat_servis_kendaraan_menandai_notifikasi_dibaca(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);

        $kendaraan = Kendaraan::create([
            'nama_kendaraan' => 'Toyota Avanza Dinas',
            'plat_nomor' => 'F 1234 ESL',
            'jenis_kendaraan' => 'Mobil',
            'status' => 'Tersedia',
            'kondisi' => 'Baik',
            'interval_servis_bulan' => 6,
            'tanggal_servis_terakhir' => now()->subMonths(7),
        ]);

        $notif = Notifikasi::create([
            'user_id' => $admin->user_id,
            'kendaraan_id' => $kendaraan->kendaraan_id,
            'tipe' => 'servis_kendaraan',
            'pesan' => 'Kendaraan jatuh tempo servis',
            'tanggal_jatuh_tempo' => now()->subDays(5),
            'sudah_dibaca' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('transportasi.servis', $kendaraan), [
                'tanggal_servis' => now()->format('Y-m-d'),
                'jenis_servis' => 'Ganti Oli',
                'biaya' => 850000,
            ])
            ->assertRedirect();

        $this->assertTrue((bool) $notif->fresh()->sudah_dibaca);
    }

    public function test_import_excel_tempel_normalisasi_rupiah_dan_validasi_panjang(): void
    {
        Barang::resetJenisCache();
        JenisBarang::create(['nama_jenis' => 'AC', 'masa_pakai_tahun' => 5]);

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan('R-IMP');

        $barisValid = implode("\t", [
            '1', 'KB-01', 'AC Split Ruang Dosen', '1', 'Daikin 1 PK', '2023', 'Rp 1.500.000', '2', 'unit', '1500000', 'BOPTN', 'v', '', '', 'Terpasang'
        ]);
        $barisInvalid = implode("\t", [
            '2', 'KB-02', str_repeat('X', 160), '2', 'Merek', '1800', '500000', '1', 'unit', '500000', 'BOPTN', 'v', '', '', ''
        ]);

        $response = $this->actingAs($admin)
            ->post(route('impor.tempel'), [
                'ruangan_id' => $ruangan->ruangan_id,
                'data_tempel' => $barisValid . "\n" . $barisInvalid,
            ]);

        $response->assertOk();
        $valid = session('impor_valid', []);
        $this->assertCount(1, $valid);
        $this->assertSame('1500000', $valid[0]['harga_satuan']);
        $this->assertSame(2, $valid[0]['kondisi_baik']);

        // Pastikan BarangImport juga mendukung centang DIR & cache JenisBarang
        $import = new BarangImport();
        $import->collection(collect([
            [
                'kode_ruang' => 'R-IMP',
                'nama_barang' => 'AC Inverter',
                'harga_satuan' => 'Rp 2.250.000',
                'jumlah' => 3,
                'b' => '✓',
                'rr' => '',
                'rb' => '',
                'tahun_perolehan' => 2024,
            ],
        ]));

        $this->assertCount(1, $import->valid);
        $this->assertSame('2250000', $import->valid[0]['harga_satuan']);
        $this->assertSame(3, $import->valid[0]['kondisi_baik']);
    }

    public function test_import_simpan_menolak_dosen_bukan_koordinator_ruangan(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan('R-LAIN');

        $this->actingAs($dosen)
            ->withSession([
                'impor_valid' => [[
                    'ruangan_id' => $ruangan->ruangan_id,
                    'kode_barang' => 'KB-1',
                    'nama_barang' => 'Kursi Rapat',
                    'nup' => '1',
                    'merek_tipe' => 'Futura',
                    'tahun_perolehan' => 2024,
                    'harga_satuan' => 400000,
                    'jumlah' => 1,
                    'satuan' => 'unit',
                    'sumber_dana' => 'RKAT',
                    'kondisi_baik' => 1,
                    'kondisi_rusak_ringan' => 0,
                    'kondisi_rusak_berat' => 0,
                    'keterangan' => '',
                ]],
                'impor_nama_file' => 'test.xlsx',
            ])
            ->post(route('impor.simpan'))
            ->assertForbidden();
    }

    public function test_rekomendasi_laporan_transportasi_filter_dan_tautan_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $ruangan = $this->buatRuangan('R-REK');

        $barangRusak = Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'AC Rusak Lama',
            'tahun_perolehan' => (int) date('Y') - 6,
            'harga_satuan' => 5000000,
            'jumlah' => 1,
            'kondisi_baik' => 0,
            'kondisi_rusak_ringan' => 0,
            'kondisi_rusak_berat' => 1,
        ]);

        Barang::create([
            'ruangan_id' => $ruangan->ruangan_id,
            'nama_barang' => 'Meja Baru Prima',
            'tahun_perolehan' => (int) date('Y'),
            'harga_satuan' => 1500000,
            'jumlah' => 2,
            'kondisi_baik' => 2,
            'kondisi_rusak_ringan' => 0,
            'kondisi_rusak_berat' => 0,
        ]);

        $this->actingAs($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('rekomendasi.index', ['kondisi' => 'Rusak Berat', 'usia_min' => 5]))
            ->assertOk()
            ->assertSee('AC Rusak Lama')
            ->assertDontSee('Meja Baru Prima');

        $this->flushHeaders();

        $this->actingAs($admin)
            ->get(route('rekomendasi.show', $barangRusak))
            ->assertOk()
            ->assertSee(route('rekomendasi.pdf', ['barang_id' => $barangRusak->barang_id]), false);

        // Laporan KPI harus mengikuti filter (1 aset bukan 2 aset)
        $resLaporan = $this->actingAs($admin)->get(route('laporan.index', ['kondisi' => 'Rusak Berat']));
        $resLaporan->assertOk();
        $this->assertSame(1, $resLaporan->viewData('totalAset'));
        $this->assertSame(1, $resLaporan->viewData('totalUnit'));

        $kendaraan = Kendaraan::create([
            'nama_kendaraan' => 'Motor Operasional',
            'plat_nomor' => 'F 9999 ABC',
            'jenis_kendaraan' => 'Motor',
            'status' => 'Tersedia',
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($admin)
            ->get(route('transportasi.show', $kendaraan))
            ->assertOk()
            ->assertDontSee(route('laporan.pdf'), false);
    }

    public function test_master_data_mendukung_vendor_dan_unit_bagian(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);

        $this->actingAs($admin)
            ->get(route('master-data.index', ['tab' => 'vendor']))
            ->assertOk()
            ->assertSee('Vendor');

        $this->actingAs($admin)
            ->post(route('master-data.store', 'vendor'), [
                'nama_vendor' => 'CV Teknik Mandiri',
                'kontak' => '081234567890',
            ])
            ->assertRedirect(route('master-data.index', ['tab' => 'vendor']));

        $vendor = Vendor::where('nama_vendor', 'CV Teknik Mandiri')->firstOrFail();
        $this->assertSame('081234567890', $vendor->kontak);

        $this->actingAs($admin)
            ->put(route('master-data.update', ['vendor', $vendor->vendor_id]), [
                'nama_vendor' => 'CV Teknik Sejahtera',
                'kontak' => '081111222333',
            ])
            ->assertRedirect(route('master-data.index', ['tab' => 'vendor']));

        $this->assertSame('CV Teknik Sejahtera', $vendor->fresh()->nama_vendor);

        $this->actingAs($admin)
            ->post(route('master-data.store', 'unit-bagian'), [
                'nama_unit' => 'Lab Ekonomi Sumberdaya',
            ])
            ->assertRedirect(route('master-data.index', ['tab' => 'unit-bagian']));

        $unit = UnitBagian::where('nama_unit', 'Lab Ekonomi Sumberdaya')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('master-data.destroy', ['unit-bagian', $unit->unit_id]))
            ->assertRedirect(route('master-data.index', ['tab' => 'unit-bagian']));

        $this->assertNull($unit->fresh());
    }

    public function test_layout_utama_memiliki_tautan_ke_edit_profil(): void
    {
        $user = User::factory()->create(['role' => 'dosen_tendik', 'status' => 'aktif']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('profile.edit'), false);
    }

    public function test_pengguna_index_dan_ajax_filter_berjalan_portabel_dan_konsisten(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif', 'nama' => 'Admin Utama']);
        User::factory()->create(['role' => null, 'status' => 'pending', 'nama' => 'Calon Pending']);

        $res = $this->actingAs($admin)->get(route('pengguna.index'));
        $res->assertOk()
            ->assertSee('Calon Pending')
            ->assertSee('Admin Utama');

        $this->assertSame(1, $res->viewData('jumlahPending'));
        $this->assertSame(2, $res->viewData('totalPengguna'));

        $this->actingAs($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('pengguna.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Calon Pending')
            ->assertDontSee('Admin Utama');
    }
}
