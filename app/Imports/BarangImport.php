<?php

namespace App\Imports;

use App\Models\Ruangan;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangImport implements ToCollection, WithHeadingRow
{
    public array $valid = [];
    public array $gagal = [];

    public function __construct(protected ?int $koordinatorId = null)
    {
    }

    public function collection($rows)
    {
        $ruanganMap = Ruangan::with('koordinator')->get()->keyBy('kode_ruang');

        foreach ($rows as $index => $row) {
            $baris = $index + 2;
            $error = [];

            $kodeRuang = trim((string) ($row['kode_ruang'] ?? ''));
            $namaBarang = trim((string) ($row['nama_barang'] ?? ''));
            $hargaSatuan = self::normalisasiHarga($row['harga_satuan'] ?? null);

            // Cek kolom kondisi B / RR / RB (dukung angka maupun centang DIR/DBR)
            $bVal = $row['baik'] ?? $row['b'] ?? null;
            $rrVal = $row['rusak_ringan'] ?? $row['rr'] ?? null;
            $rbVal = $row['rusak_berat'] ?? $row['rb'] ?? null;

            if ($bVal !== null || $rrVal !== null || $rbVal !== null) {
                $kondisiBaik = self::parseKondisiNilai($bVal, ['b', 'baik']);
                $kondisiRR = self::parseKondisiNilai($rrVal, ['rr', 'rusak ringan']);
                $kondisiRB = self::parseKondisiNilai($rbVal, ['rb', 'rusak berat']);
                $jumlah = $kondisiBaik + $kondisiRR + $kondisiRB;
                $jmlCol = is_numeric($row['jumlah'] ?? null) ? max(0, (int) $row['jumlah']) : 0;

                if ($jumlah === 1 && $jmlCol > 1) {
                    if ($kondisiBaik === 1) {
                        $kondisiBaik = $jmlCol;
                    } elseif ($kondisiRR === 1) {
                        $kondisiRR = $jmlCol;
                    } elseif ($kondisiRB === 1) {
                        $kondisiRB = $jmlCol;
                    }
                    $jumlah = $jmlCol;
                } elseif ($jumlah === 0 && $jmlCol > 0) {
                    $jumlah = $jmlCol;
                    $kondisiBaik = $jumlah;
                }
            } else {
                // Format lama / kolom kondisi tunggal
                $jumlah = is_numeric($row['jumlah'] ?? null) ? max(0, (int) $row['jumlah']) : 0;
                $kondisiTunggal = trim((string) ($row['kondisi'] ?? 'Baik'));
                if ($kondisiTunggal === 'Rusak Ringan') {
                    $kondisiBaik = 0;
                    $kondisiRR = $jumlah;
                    $kondisiRB = 0;
                } elseif ($kondisiTunggal === 'Rusak Berat') {
                    $kondisiBaik = 0;
                    $kondisiRR = 0;
                    $kondisiRB = $jumlah;
                } else {
                    $kondisiBaik = $jumlah;
                    $kondisiRR = 0;
                    $kondisiRB = 0;
                }
            }

            $ruangan = $ruanganMap->get($kodeRuang);

            if (!$namaBarang) {
                $error[] = 'Nama barang wajib diisi';
            }
            if (!$ruangan) {
                $error[] = "Kode ruang '{$kodeRuang}' tidak ditemukan";
            } elseif ($this->koordinatorId !== null && !$ruangan->dikoordinasiOleh($this->koordinatorId)) {
                $error[] = 'Anda tidak berwenang menambahkan barang ke ruangan ini';
            }
            if ($jumlah < 1) {
                $error[] = 'Total jumlah barang minimal 1 unit';
            }
            if ($hargaSatuan === null) {
                $error[] = 'Harga satuan harus angka';
            }

            $tahun = $row['tahun_perolehan'] ?? null;

            $data = [
                'baris' => $baris,
                'kode_ruang' => $kodeRuang,
                'nama_barang' => $namaBarang,
                'kode_barang' => trim((string) ($row['kode_barang'] ?? '')),
                'nup' => trim((string) ($row['nup'] ?? '')),
                'merek_tipe' => trim((string) ($row['merek_tipe'] ?? '')),
                'tahun_perolehan' => ($tahun !== null && $tahun !== '') ? $tahun : null,
                'jumlah' => $jumlah,
                'satuan' => trim((string) ($row['satuan'] ?? '')),
                'harga_satuan' => $hargaSatuan ?? 0,
                'sumber_dana' => trim((string) ($row['sumber_dana'] ?? '')),
                'kondisi_baik' => $kondisiBaik,
                'kondisi_rusak_ringan' => $kondisiRR,
                'kondisi_rusak_berat' => $kondisiRB,
                'keterangan' => trim((string) ($row['keterangan'] ?? '')),
                'ruangan_id' => $ruangan?->ruangan_id,
            ];

            $error = array_merge($error, self::validasiPanjangDanTahun($data));

            if (empty($error) && $data['tahun_perolehan'] !== null) {
                $data['tahun_perolehan'] = (int) $data['tahun_perolehan'];
            }

            if (empty($error)) {
                $this->valid[] = $data;
            } else {
                $this->gagal[] = [...$data, 'alasan' => implode(', ', $error)];
            }
        }
    }

    public static function parseKondisiNilai(mixed $val, array $extraTrueTokens = []): int
    {
        $str = trim((string) ($val ?? ''));
        if ($str === '') {
            return 0;
        }
        if (is_numeric($str)) {
            return max(0, (int) $str);
        }

        $truthy = array_merge(['v', 'x', '✓', 'true', 'ya'], $extraTrueTokens);

        return in_array(strtolower($str), $truthy, true) ? 1 : 0;
    }

    public static function normalisasiHarga(mixed $val): ?string
    {
        $str = trim((string) ($val ?? ''));
        if ($str === '' || $str === '-') {
            return '0';
        }

        $str = preg_replace('/^rp\s*/i', '', $str) ?? $str;
        $str = str_replace([',-', ' '], '', trim($str));

        if (str_contains($str, ',')) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $str)) {
            $str = str_replace('.', '', $str);
        }

        return (is_numeric($str) && (float) $str >= 0) ? (string) $str : null;
    }

    public static function validasiPanjangDanTahun(array $row): array
    {
        $errors = [];
        $batas = [
            'nama_barang' => ['Nama barang', 150],
            'kode_barang' => ['Kode barang', 50],
            'nup' => ['NUP', 50],
            'merek_tipe' => ['Merek/tipe', 100],
            'satuan' => ['Satuan', 20],
            'sumber_dana' => ['Sumber dana', 100],
        ];

        foreach ($batas as $field => [$label, $max]) {
            if (!empty($row[$field]) && mb_strlen((string) $row[$field]) > $max) {
                $errors[] = "{$label} maksimal {$max} karakter";
            }
        }

        $tahun = $row['tahun_perolehan'] ?? null;
        if ($tahun !== null && $tahun !== '' && (!is_numeric($tahun) || (int) $tahun < 1990 || (int) $tahun > (int) date('Y'))) {
            $errors[] = 'Tahun perolehan harus antara 1990 - ' . date('Y');
        }

        return $errors;
    }
}