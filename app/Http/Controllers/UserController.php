<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                    ->orWhere('email', 'like', '%' . $request->cari . '%');
            });
        }

        // Akun pending ditampilkan paling atas secara portabel (MySQL & SQLite)
        $pengguna = $query->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'aktif' THEN 2 WHEN 'nonaktif' THEN 3 ELSE 4 END")
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pengguna._table', compact('pengguna'));
        }

        $statusGroup = User::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $jumlahPending = (int) ($statusGroup['pending'] ?? 0);
        $totalAktif = (int) ($statusGroup['aktif'] ?? 0);
        $totalNonaktif = (int) ($statusGroup['nonaktif'] ?? 0);
        $totalPengguna = $jumlahPending + $totalAktif + $totalNonaktif;

        $roleGroup = User::whereNotNull('role')->selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');
        $roleCounts = [
            'admin' => (int) ($roleGroup['admin'] ?? 0),
            'dosen_tendik' => (int) ($roleGroup['dosen_tendik'] ?? 0),
            'teknisi' => (int) ($roleGroup['teknisi'] ?? 0),
            'pimpinan' => (int) ($roleGroup['pimpinan'] ?? 0),
        ];

        return view('pengguna.index', compact(
            'pengguna',
            'jumlahPending',
            'totalPengguna',
            'totalAktif',
            'totalNonaktif',
            'roleCounts'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,dosen_tendik,teknisi,pimpinan',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => 'aktif',
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email,' . $pengguna->user_id . ',user_id',
            'role' => 'required|in:admin,dosen_tendik,teknisi,pimpinan',
            'status' => 'required|in:pending,aktif,nonaktif',
        ]);

        // Cegah admin menonaktifkan atau menurunkan role akun sendiri agar tidak terkunci sistem
        if ($pengguna->user_id === auth()->id() && ($validated['status'] !== 'aktif' || $validated['role'] !== 'admin')) {
            return back()
                ->withErrors(['status' => 'Anda tidak dapat menonaktifkan atau menurunkan role akun Admin Anda sendiri.'])
                ->withInput();
        }

        $pengguna->update($validated);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->user_id === auth()->id()) {
            return back()->withErrors(['umum' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        try {
            $pengguna->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors([
                'umum' => 'Akun pengguna tidak dapat dihapus karena masih memiliki riwayat pengajuan, peminjaman, atau impor. Silakan ubah statusnya menjadi Nonaktif.',
            ]);
        }

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}