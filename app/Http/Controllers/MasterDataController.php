<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gedung;
use App\Models\JenisBarang;
use App\Models\Vendor;
use App\Models\UnitBagian;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    // Peta tipe URL -> [Model class, nama kolom utama, aturan validasi tambahan, icon, deskripsi]
    private array $peta = [
        'gedung' => [
            'model' => Gedung::class,
            'kolom' => 'nama_gedung',
            'label' => 'Gedung',
            'icon' => 'building-office-2',
            'deskripsi' => 'Gedung dan lokasi perkuliahan/laboratorium ESL',
        ],
        'jenis-barang' => [
            'model' => JenisBarang::class,
            'kolom' => 'nama_jenis',
            'label' => 'Jenis Barang',
            'icon' => 'tag',
            'deskripsi' => 'Kategori inventaris & masa pakai standar aset',
        ],
        'vendor' => [
            'model' => Vendor::class,
            'kolom' => 'nama_vendor',
            'label' => 'Vendor',
            'icon' => 'wrench-screwdriver',
            'deskripsi' => 'Penyedia jasa servis, pemeliharaan, dan pengadaan barang',
        ],
        'unit-bagian' => [
            'model' => UnitBagian::class,
            'kolom' => 'nama_unit',
            'label' => 'Unit / Bagian',
            'icon' => 'squares-2x2',
            'deskripsi' => 'Unit kerja, laboratorium, dan bagian di lingkungan ESL',
        ],
    ];

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $tab = $request->get('tab', 'gedung');
        if (!array_key_exists($tab, $this->peta)) {
            abort(404);
        }

        $konfig = $this->peta[$tab];
        $query = $konfig['model']::query();

        // Eager count relasi terkait untuk tabel informasi
        if ($tab === 'gedung') {
            $query->withCount('ruangan');
        } elseif ($tab === 'jenis-barang') {
            $query->withCount('barang');
        } elseif ($tab === 'vendor') {
            $query->withCount('pemeliharaan');
        } elseif ($tab === 'unit-bagian') {
            $query->withCount('users');
        }

        // Filter pencarian kata kunci
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($konfig, $tab, $q) {
                $sub->where($konfig['kolom'], 'like', "%{$q}%");
                if ($tab === 'vendor') {
                    $sub->orWhere('kontak', 'like', "%{$q}%");
                }
            });
        }

        $data = $query->orderBy($konfig['kolom'])->paginate(10)->withQueryString();

        // Hitung total tiap entitas master data untuk tab badge & KPI Bento cards
        $tabCounts = collect($this->peta)->map(fn ($cfg) => $cfg['model']::count())->all();

        if ($request->ajax()) {
            return view('master-data._table', compact('tab', 'data', 'konfig'));
        }

        return view('master-data.index', [
            'tab' => $tab,
            'data' => $data,
            'konfig' => $konfig,
            'daftarTab' => $this->peta,
            'tabCounts' => $tabCounts,
        ]);
    }

    public function store(Request $request, string $tipe)
    {
        $this->authorizeAdmin();
        $konfig = $this->ambilKonfig($tipe);

        $rules = [$konfig['kolom'] => 'required|string|max:150'];
        if ($tipe === 'vendor') {
            $rules['kontak'] = 'nullable|string|max:100';
        } elseif ($tipe === 'jenis-barang') {
            $rules['masa_pakai_tahun'] = 'nullable|integer|min:1|max:50';
        }

        $validated = $request->validate($rules);

        $konfig['model']::create($validated);
        if ($tipe === 'jenis-barang') {
            Barang::resetJenisCache();
        }

        return redirect()->route('master-data.index', ['tab' => $tipe])->with('success', $konfig['label'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, string $tipe, int $id)
    {
        $this->authorizeAdmin();
        $konfig = $this->ambilKonfig($tipe);

        $item = $konfig['model']::findOrFail($id);

        $rules = [$konfig['kolom'] => 'required|string|max:150'];
        if ($tipe === 'vendor') {
            $rules['kontak'] = 'nullable|string|max:100';
        } elseif ($tipe === 'jenis-barang') {
            $rules['masa_pakai_tahun'] = 'nullable|integer|min:1|max:50';
        }

        $validated = $request->validate($rules);

        $item->update($validated);
        if ($tipe === 'jenis-barang') {
            Barang::resetJenisCache();
        }

        return redirect()->route('master-data.index', ['tab' => $tipe])->with('success', $konfig['label'] . ' berhasil diperbarui.');
    }

    public function destroy(string $tipe, int $id)
    {
        $this->authorizeAdmin();
        $konfig = $this->ambilKonfig($tipe);

        try {
            $konfig['model']::findOrFail($id)->delete();
            if ($tipe === 'jenis-barang') {
                Barang::resetJenisCache();
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors(['umum' => $konfig['label'] . ' tidak dapat dihapus karena masih digunakan oleh data lain.']);
        }

        return redirect()->route('master-data.index', ['tab' => $tipe])->with('success', $konfig['label'] . ' berhasil dihapus.');
    }

    private function ambilKonfig(string $tipe): array
    {
        if (!array_key_exists($tipe, $this->peta)) {
            abort(404);
        }

        return $this->peta[$tipe];
    }

    private function authorizeAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengelola master data.');
        }
    }
}