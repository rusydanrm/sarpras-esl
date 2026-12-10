<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gedung;
use App\Models\JenisBarang;
use App\Models\Pemeliharaan;
use App\Models\Pengajuan;
use App\Models\Ruangan;
use App\Models\User;
use App\Models\Vendor;
use App\Exports\RekomendasiBarangExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Barryvdh\DomPDF\Facade\Pdf;

class RekomendasiController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only(['gedung_id', 'jenis_id', 'kondisi', 'usia_min', 'q']);

        $preview = Barang::with([
            'ruangan.gedung',
            'ruangan.koordinator',
            'jenis',
            'pemeliharaan.teknisi',
            'pemeliharaan.vendor',
        ])
            ->filter($filter)
            ->orderByRaw('(kondisi_rusak_berat + kondisi_rusak_ringan) DESC')
            ->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('rekomendasi._table', compact('preview'));
        }

        // Hitung Metrik Monitoring & Pemeliharaan (MR KPI) langsung via SQL agregat
        $kpi = Barang::selectRaw('COUNT(*) as total_aset, COALESCE(SUM(jumlah), 0) as total_unit, COALESCE(SUM(kondisi_baik), 0) as total_baik, COALESCE(SUM(kondisi_rusak_ringan), 0) as total_rr, COALESCE(SUM(kondisi_rusak_berat), 0) as total_rb')->first();
        $totalAset = (int) ($kpi->total_aset ?? 0);
        $totalUnit = (int) ($kpi->total_unit ?? 0);
        $totalBaik = (int) ($kpi->total_baik ?? 0);
        $totalRusakRingan = (int) ($kpi->total_rr ?? 0);
        $totalRusakBerat = (int) ($kpi->total_rb ?? 0);
        $totalPerluPerbaikan = $totalRusakRingan + $totalRusakBerat;

        $servisStats = Pemeliharaan::whereHas('barang')
            ->selectRaw('COUNT(*) as total_riwayat, COALESCE(SUM(biaya), 0) as total_biaya')
            ->first();
        $totalBiayaServis = (float) ($servisStats->total_biaya ?? 0);
        $totalRiwayatServis = (int) ($servisStats->total_riwayat ?? 0);

        $gedungList = Gedung::orderBy('nama_gedung')->get();
        $jenisList = JenisBarang::orderBy('nama_jenis')->get();

        $bolehKelolaServis = in_array(auth()->user()->role, ['admin', 'teknisi']);
        $barangList = $bolehKelolaServis ? Barang::with('ruangan')->orderBy('nama_barang')->get() : collect();
        $vendorList = $bolehKelolaServis ? Vendor::orderBy('nama_vendor')->get() : collect();
        $teknisiList = $bolehKelolaServis ? User::where('role', 'teknisi')->where('status', 'aktif')->orderBy('nama')->get() : collect();
        $pengajuanSelesai = $bolehKelolaServis
            ? Pengajuan::where('status', 'Selesai')
                ->whereIn('jenis_pengajuan', ['Perbaikan', 'Pemeliharaan', 'Penggantian'])
                ->whereDoesntHave('pemeliharaan')
                ->with('barang')
                ->get()
            : collect();

        return view('rekomendasi.index', compact(
            'preview',
            'gedungList',
            'jenisList',
            'filter',
            'totalAset',
            'totalUnit',
            'totalBaik',
            'totalRusakRingan',
            'totalRusakBerat',
            'totalPerluPerbaikan',
            'totalBiayaServis',
            'totalRiwayatServis',
            'barangList',
            'vendorList',
            'teknisiList',
            'pengajuanSelesai'
        ));
    }

    public function eksporExcel(Request $request)
    {
        $filter = $request->only(['gedung_id', 'jenis_id', 'kondisi', 'usia_min', 'q', 'barang_id']);

        return ExcelFacade::download(
            new RekomendasiBarangExport($filter),
            'laporan-monitoring-repair-mr-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function eksporPdf(Request $request)
    {
        $filter = $request->only(['gedung_id', 'jenis_id', 'kondisi', 'usia_min', 'q', 'barang_id']);

        $export = new RekomendasiBarangExport($filter);
        $data = $export->collection();

        $totalBiayaServis = $data->sum(fn($b) => $b->pemeliharaan->sum('biaya'));
        $totalRusakRingan = $data->sum('kondisi_rusak_ringan');
        $totalRusakBerat = $data->sum('kondisi_rusak_berat');
        $totalPerluPerbaikan = $totalRusakRingan + $totalRusakBerat;

        $pdf = Pdf::loadView('rekomendasi.pdf', [
            'data' => $data,
            'tanggal' => now()->format('d/m/Y H:i'),
            'totalBiayaServis' => $totalBiayaServis,
            'totalRusakRingan' => $totalRusakRingan,
            'totalRusakBerat' => $totalRusakBerat,
            'totalPerluPerbaikan' => $totalPerluPerbaikan,
            'filter' => $filter,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-monitoring-repair-mr-' . now()->format('Ymd-His') . '.pdf');
    }

    public function show(Barang $barang)
    {
        $barang->load([
            'ruangan.gedung',
            'ruangan.koordinator',
            'jenis',
            'pemeliharaan.teknisi',
            'pemeliharaan.vendor',
        ]);

        $teknisiList = \App\Models\User::where('role', 'teknisi')->where('status', 'aktif')->orderBy('nama')->get();
        $vendorList = \App\Models\Vendor::orderBy('nama_vendor')->get();
        $gedungList = Gedung::orderBy('nama_gedung')->get();
        $jenisList = JenisBarang::orderBy('nama_jenis')->get();
        $ruanganList = Ruangan::with('gedung')->orderBy('nama_ruang')->get();

        return view('rekomendasi.show', compact('barang', 'teknisiList', 'vendorList', 'gedungList', 'jenisList', 'ruanganList'));
    }
}
