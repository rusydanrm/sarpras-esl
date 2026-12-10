<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanBarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected array $filter)
    {
    }

    public function collection()
    {
        return Barang::with(['ruangan.gedung', 'jenis'])
            ->filter($this->filter)
            ->orderBy('nama_barang')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Kode Barang',
            'Kategori / Jenis',
            'Ruangan',
            'Gedung',
            'Baik',
            'Rusak Ringan',
            'Rusak Berat',
            'Total Jumlah',
            'Satuan',
            'Harga Satuan',
            'Jumlah Harga Perolehan',
            'Sumber Dana',
            'Tahun Perolehan',
            'Masa Manfaat (Thn)',
            'Penyusutan / Tahun (Rp)',
            'Akumulasi Penyusutan (Rp)',
            'Nilai Buku Saat Ini (Rp)',
        ];
    }

    public function map($barang): array
    {
        return [
            $barang->nama_barang,
            $barang->kode_barang,
            $barang->jenis?->nama_jenis ?? '-',
            $barang->ruangan?->nama_ruang ?? '-',
            $barang->ruangan?->gedung?->nama_gedung ?? '-',
            $barang->kondisi_baik,
            $barang->kondisi_rusak_ringan,
            $barang->kondisi_rusak_berat,
            $barang->jumlah,
            $barang->satuan,
            $barang->harga_satuan,
            $barang->total_harga,
            $barang->sumber_dana,
            $barang->tahun_perolehan,
            $barang->masa_pakai,
            $barang->nilai_penyusutan_tahun,
            $barang->akumulasi_penyusutan,
            $barang->nilai_buku,
        ];
    }
}