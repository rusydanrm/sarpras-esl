<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekomendasiBarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected array $filter = [])
    {
    }

    public function collection()
    {
        return Barang::with(['ruangan.gedung', 'jenis', 'pemeliharaan'])
            ->filter($this->filter)
            ->orderByRaw('(kondisi_rusak_berat + kondisi_rusak_ringan) DESC')
            ->orderBy('nama_barang')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Kode Barang',
            'NUP',
            'Ruangan',
            'Gedung',
            'Kategori / Jenis',
            'Tahun Perolehan',
            'Usia (Tahun)',
            'Masa Pakai Standar',
            'Baik',
            'Rusak Ringan',
            'Rusak Berat',
            'Total Jumlah',
            'Satuan',
            'Harga Satuan (Rp)',
            'Total Nilai Perolehan (Rp)',
            'Akumulasi Penyusutan (Rp)',
            'Nilai Buku Saat Ini (Rp)',
            'Frekuensi Servis',
            'Total Biaya Servis (Rp)',
            'Tanggal Servis Terakhir',
        ];
    }

    public function map($barang): array
    {
        $jumlahServis = $barang->pemeliharaan->count();
        $totalBiaya = $barang->pemeliharaan->sum('biaya');
        $servisTerakhir = $barang->pemeliharaan->first();

        return [
            $barang->nama_barang,
            $barang->kode_barang ?? '-',
            $barang->nup ?? '-',
            $barang->ruangan?->nama_ruang ?? '-',
            $barang->ruangan?->gedung?->nama_gedung ?? '-',
            $barang->jenis?->nama_jenis ?? '-',
            $barang->tahun_perolehan ?? '-',
            $barang->usia_tahun !== null ? $barang->usia_tahun . ' thn' : '-',
            $barang->masa_pakai . ' thn',
            $barang->kondisi_baik,
            $barang->kondisi_rusak_ringan,
            $barang->kondisi_rusak_berat,
            $barang->jumlah,
            $barang->satuan ?? 'unit',
            $barang->harga_satuan,
            $barang->total_harga,
            $barang->akumulasi_penyusutan,
            $barang->nilai_buku,
            $jumlahServis . 'x',
            $totalBiaya,
            $servisTerakhir?->tanggal_tindakan ? $servisTerakhir->tanggal_tindakan->format('d/m/Y') : '-',
        ];
    }
}

