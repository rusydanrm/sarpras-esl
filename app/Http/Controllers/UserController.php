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

        // Akun pending ditampilkan paling atas supaya tidak terlewat
        $pengguna = $query->orderByRaw("FIELD(status, 'pending', 'aktif', 'nonaktif')")
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $jumlahPending = User::where('status', 'pending')->count();
        $totalPengguna = User::count();
        $totalAktif = User::where('status', 'aktif')->count();
        $totalNonaktif = User::where('status', 'nonaktif')->count();

        $roleCounts = [
            'admin' => User::where('role', 'admin')->count(),
            'dosen_tendik' => User::where('role', 'dosen_tendik')->count(),
            'teknisi' => User::where('role', 'teknisi')->count(),
            'pimpinan' => User::where('role', 'pimpinan')->count(),
        ];

        if ($request->ajax()) {
            return view('pengguna._table', compact('pengguna'));
        }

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