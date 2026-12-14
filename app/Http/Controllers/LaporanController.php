<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request): Response
    {
        $user = Auth::user();

        $query = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id');

        if ($user->peran !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $transaksi = $query->get();

        $pdf = Pdf::loadView('laporan.peminjaman-pdf', [
            'transaksi' => $transaksi,
            'user' => $user,
            'tanggalCetak' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        if ($request->boolean('download')) {
            return $pdf->download('laporan-peminjaman-lab.pdf');
        }

        return $pdf->stream('laporan-peminjaman-lab.pdf');
    }
}
