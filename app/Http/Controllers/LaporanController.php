<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gedung;
use App\Exports\LaporanBarangExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only(['gedung_id', 'kondisi', 'sumber_dana', 'tahun', 'q']);

        $preview = Barang::with(['ruangan.gedung', 'jenis'])
            ->filter($filter)
            ->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('laporan._table', compact('preview'));
        }

        $gedungList = Gedung::orderBy('nama_gedung')->get();
        $tahunList = Barang::select('tahun_perolehan')
            ->whereNotNull('tahun_perolehan')
            ->where('tahun_perolehan', '>', 0)
            ->distinct()
            ->orderByDesc('tahun_perolehan')
            ->pluck('tahun_perolehan');

        // Metrik Ringkasan Inventaris untuk Bento KPI Cards mengikuti filter aktif
        $kpiQuery = Barang::filter($filter);
        $kpi = (clone $kpiQuery)
            ->selectRaw('COUNT(*) as total_aset, COALESCE(SUM(jumlah), 0) as total_unit, COALESCE(SUM(COALESCE(total_harga, harga_satuan * jumlah)), 0) as total_nilai_perolehan, COALESCE(SUM(kondisi_baik), 0) as total_baik, COALESCE(SUM(kondisi_rusak_ringan + kondisi_rusak_berat), 0) as total_rusak')
            ->first();

        $totalAset = (int) ($kpi->total_aset ?? 0);
        $totalUnit = (int) ($kpi->total_unit ?? 0);
        $totalNilaiPerolehan = (float) ($kpi->total_nilai_perolehan ?? 0);
        $totalBaik = (int) ($kpi->total_baik ?? 0);
        $totalRusak = (int) ($kpi->total_rusak ?? 0);

        $filteredValuasi = (clone $kpiQuery)
            ->with('jenis')
            ->get(['barang_id', 'jenis_id', 'tahun_perolehan', 'masa_manfaat', 'harga_satuan', 'jumlah', 'total_harga']);
        $totalAkumulasiPenyusutan = (float) $filteredValuasi->sum('akumulasi_penyusutan');
        $totalNilaiBuku = (float) $filteredValuasi->sum('nilai_buku');

        return view('laporan.index', compact(
            'preview',
            'gedungList',
            'tahunList',
            'filter',
            'totalAset',
            'totalUnit',
            'totalNilaiPerolehan',
            'totalAkumulasiPenyusutan',
            'totalNilaiBuku',
            'totalBaik',
            'totalRusak'
        ));
    }

    public function eksporExcel(Request $request)
    {
        $filter = $request->only(['gedung_id', 'kondisi', 'sumber_dana', 'tahun', 'q']);

        return ExcelFacade::download(new LaporanBarangExport($filter), 'laporan-sarpras-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function eksporPdf(Request $request)
    {
        $filter = $request->only(['gedung_id', 'kondisi', 'sumber_dana', 'tahun', 'q']);

        $data = Barang::with(['ruangan.gedung', 'jenis'])
            ->filter($filter)
            ->orderBy('nama_barang')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', [
            'data' => $data,
            'tanggal' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-sarpras-' . now()->format('Ymd-His') . '.pdf');
    }
}