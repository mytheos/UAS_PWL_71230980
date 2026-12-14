<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        if (Auth::user()->peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('anggota.dashboard');
    }

    public function admin(): View
    {
        $totalPeralatan = Peralatan::count();
        $totalStok = (int) Peralatan::sum('stok');
        $sedangDipinjam = TransaksiPeminjaman::where('status', 'dipinjam')->count();
        $totalPengguna = User::count();
        $transaksiTerbaru = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPeralatan',
            'totalStok',
            'sedangDipinjam',
            'totalPengguna',
            'transaksiTerbaru'
        ));
    }

    public function anggota(): View
    {
        $user = Auth::user();
        $totalPeralatan = Peralatan::where('stok', '>', 0)->count();
        $pinjamanAktif = TransaksiPeminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        $pinjamanSelesai = TransaksiPeminjaman::where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->count();
        $riwayatTerbaru = TransaksiPeminjaman::with('peralatan')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('anggota.dashboard', compact(
            'user',
            'totalPeralatan',
            'pinjamanAktif',
            'pinjamanSelesai',
            'riwayatTerbaru'
        ));
    }
}
