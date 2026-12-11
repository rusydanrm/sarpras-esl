<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Pengajuan::with(['pemohon', 'verifikator', 'barang.ruangan', 'ruangan.koordinator']);
        $baseQuery = Pengajuan::query();

        // Dosen/Tendik hanya melihat pengajuannya sendiri; Teknisi melihat pengajuannya sendiri + tiket yang siap/sedang/sudah dikerjakan
        if ($user->role === 'dosen_tendik') {
            $query->where('user_id', $user->user_id);
            $baseQuery->where('user_id', $user->user_id);
        } elseif ($user->role === 'teknisi') {
            $scopeTeknisi = function ($q) use ($user) {
                $q->where('user_id', $user->user_id)
                    ->orWhereIn('status', ['Disetujui', 'Diproses', 'Selesai']);
            };
            $query->where($scopeTeknisi);
            $baseQuery->where($scopeTeknisi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_pengajuan', $request->jenis);
        }

        $pengajuan = $query->orderByDesc('tanggal_pengajuan')->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('pengajuan._table', compact('pengajuan'));
        }

        $statusCounts = $baseQuery
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
        $totalSemua = array_sum($statusCounts);

        $barangList = $user->role === 'pimpinan'
            ? collect()
            : Barang::with('ruangan')->orderBy('nama_barang')->get();

        return view('pengajuan.index', compact('pengajuan', 'barangList', 'statusCounts', 'totalSemua'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'pimpinan') {
            abort(403, 'Pimpinan hanya berwenang menyetujui atau menolak pengajuan.');
        }

        $validated = $request->validate([
            'jenis_pengajuan' => 'required|in:Pengadaan,Perbaikan,Pemeliharaan,Penggantian',
            'barang_id' => [
                Rule::requiredIf(fn () => in_array($request->input('jenis_pengajuan'), ['Perbaikan', 'Pemeliharaan', 'Penggantian'], true)),
                'nullable',
                'exists:barang,barang_id',
            ],
            'ruangan_id' => 'nullable|exists:ruangan,ruangan_id',
            'deskripsi' => 'required|string|max:1000',
        ]);

        Pengajuan::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function verifikasi(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeRole(['admin'], 'Hanya Admin yang dapat memverifikasi pengajuan.');
        $this->authorizeStatus($pengajuan, 'Diajukan');

        $pengajuan->update([
            'status' => 'Diverifikasi',
            'verifikator_id' => auth()->id(),
            'tanggal_verifikasi' => now(),
        ]);

        return back()->with('success', 'Pengajuan telah diverifikasi, menunggu persetujuan Pimpinan.');
    }

    public function setujui(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeRole(['pimpinan'], 'Hanya Pimpinan yang dapat menyetujui pengajuan.');
        $this->authorizeStatus($pengajuan, 'Diverifikasi');

        $validated = $request->validate(['catatan_verifikasi' => 'nullable|string|max:500']);

        $pengajuan->update([
            'status' => 'Disetujui',
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
        ]);

        return back()->with('success', 'Pengajuan telah disetujui.');
    }

    public function tolak(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeRole(['pimpinan'], 'Hanya Pimpinan yang dapat menolak pengajuan.');
        $this->authorizeStatus($pengajuan, 'Diverifikasi');

        $validated = $request->validate(['catatan_verifikasi' => 'required|string|max:500']);

        $pengajuan->update([
            'status' => 'Ditolak',
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
        ]);

        return back()->with('success', 'Pengajuan telah ditolak.');
    }

    public function proses(Pengajuan $pengajuan)
    {
        $this->authorizeRole(['admin', 'teknisi'], 'Anda tidak memiliki akses untuk memproses pengajuan ini.');
        $this->authorizeStatus($pengajuan, 'Disetujui');

        $pengajuan->update(['status' => 'Diproses']);

        return back()->with('success', 'Pengajuan sedang diproses.');
    }

    public function selesai(Pengajuan $pengajuan)
    {
        $this->authorizeRole(['admin', 'teknisi'], 'Anda tidak memiliki akses untuk menyelesaikan pengajuan ini.');
        $this->authorizeStatus($pengajuan, 'Diproses');

        $pengajuan->update(['status' => 'Selesai']);

        return back()->with('success', 'Pengajuan telah diselesaikan.');
    }

    private function authorizeRole(array $roles, string $pesan): void
    {
        if (! in_array(auth()->user()->role, $roles)) {
            abort(403, $pesan);
        }
    }

    private function authorizeStatus(Pengajuan $pengajuan, string $statusDiharapkan): void
    {
        if ($pengajuan->status !== $statusDiharapkan) {
            abort(422, 'Status pengajuan sudah berubah, silakan muat ulang halaman.');
        }
    }
}