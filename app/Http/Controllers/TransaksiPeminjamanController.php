<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiPeminjamanController extends Controller
{
    // --- Bagian Admin (mengelola seluruh transaksi) ---

    public function adminIndex(): View
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->orderByDesc('id')
            ->get();

        return view('transaksi.index', [
            'transaksi' => $transaksi,
            'isAdmin' => true,
        ]);
    }

    public function adminCreate(): View
    {
        $peralatan = Peralatan::orderBy('nama_alat')->get();
        $users = User::orderBy('name')->get();

        return view('transaksi.create', [
            'peralatan' => $peralatan,
            'users' => $users,
            'isAdmin' => true,
        ]);
    }

    public function adminStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'peralatan_id' => ['required', 'integer', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        $this->simpanPeminjaman($validated, (int) $validated['user_id']);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan dan stok dikurangi.');
    }

    public function adminEdit(TransaksiPeminjaman $transaksi): View
    {
        $peralatan = Peralatan::orderBy('nama_alat')->get();
        $users = User::orderBy('name')->get();

        return view('transaksi.edit', [
            'transaksi' => $transaksi,
            'peralatan' => $peralatan,
            'users' => $users,
            'isAdmin' => true,
        ]);
    }

    public function adminUpdate(Request $request, TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'peralatan_id' => ['required', 'integer', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', Rule::in(['dipinjam', 'dikembalikan'])],
        ]);

        $this->ubahPeminjaman($transaksi, $validated, (int) $validated['user_id']);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui dan stok sudah disesuaikan.');
    }

    public function adminKembalikan(TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $berhasil = $this->prosesPengembalian($transaksi);

        return redirect()->route('admin.transaksi.index')
            ->with($berhasil ? 'success' : 'info', $berhasil
                ? 'Peralatan berhasil dikembalikan dan stok bertambah.'
                : 'Transaksi ini sudah berstatus dikembalikan.');
    }

    public function adminDestroy(TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $this->hapusPeminjaman($transaksi);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

    // --- Bagian Anggota (hanya transaksi miliknya sendiri) ---

    public function anggotaIndex(): View
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('transaksi.index', [
            'transaksi' => $transaksi,
            'isAdmin' => false,
        ]);
    }

    public function anggotaCreate(): View
    {
        $peralatan = Peralatan::orderBy('nama_alat')->get();

        return view('transaksi.create', [
            'peralatan' => $peralatan,
            'users' => collect([Auth::user()]),
            'isAdmin' => false,
        ]);
    }

    public function anggotaStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'peralatan_id' => ['required', 'integer', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        $this->simpanPeminjaman($validated, (int) Auth::id());

        return redirect()->route('anggota.transaksi.index')
            ->with('success', 'Peminjaman berhasil diajukan dan stok peralatan dikurangi.');
    }

    public function anggotaEdit(TransaksiPeminjaman $transaksi): View
    {
        $this->cekPemilik($transaksi);

        $peralatan = Peralatan::orderBy('nama_alat')->get();

        return view('transaksi.edit', [
            'transaksi' => $transaksi,
            'peralatan' => $peralatan,
            'users' => collect([Auth::user()]),
            'isAdmin' => false,
        ]);
    }

    public function anggotaUpdate(Request $request, TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $this->cekPemilik($transaksi);

        $validated = $request->validate([
            'peralatan_id' => ['required', 'integer', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', Rule::in(['dipinjam', 'dikembalikan'])],
        ]);

        $this->ubahPeminjaman($transaksi, $validated, (int) Auth::id());

        return redirect()->route('anggota.transaksi.index')
            ->with('success', 'Transaksi peminjaman Anda berhasil diperbarui.');
    }

    public function anggotaKembalikan(TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $this->cekPemilik($transaksi);

        $berhasil = $this->prosesPengembalian($transaksi);

        return redirect()->route('anggota.transaksi.index')
            ->with($berhasil ? 'success' : 'info', $berhasil
                ? 'Peralatan berhasil dikembalikan dan stok bertambah.'
                : 'Transaksi ini sudah berstatus dikembalikan.');
    }

    public function anggotaDestroy(TransaksiPeminjaman $transaksi): RedirectResponse
    {
        $this->cekPemilik($transaksi);

        $this->hapusPeminjaman($transaksi);

        return redirect()->route('anggota.transaksi.index')
            ->with('success', 'Transaksi peminjaman Anda berhasil dihapus.');
    }

    // --- Helper integritas stok dan kepemilikan ---

    private function cekPemilik(TransaksiPeminjaman $transaksi): void
    {
        if ((int) $transaksi->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke data peminjaman milik pengguna lain.');
        }
    }

    private function simpanPeminjaman(array $validated, int $userId): void
    {
        DB::transaction(function () use ($validated, $userId): void {
            $peralatan = Peralatan::lockForUpdate()->findOrFail($validated['peralatan_id']);

            if ($peralatan->stok < (int) $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$peralatan->nama_alat} tidak mencukupi (tersedia {$peralatan->stok} unit).",
                ]);
            }

            $peralatan->decrement('stok', (int) $validated['jumlah']);

            TransaksiPeminjaman::create([
                'user_id' => $userId,
                'peralatan_id' => $peralatan->id,
                'jumlah' => (int) $validated['jumlah'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
        });
    }

    private function ubahPeminjaman(TransaksiPeminjaman $transaksi, array $validated, int $userId): void
    {
        DB::transaction(function () use ($transaksi, $validated, $userId): void {
            $data = TransaksiPeminjaman::lockForUpdate()->findOrFail($transaksi->id);

            if ($data->status === 'dipinjam') {
                $alatLama = Peralatan::lockForUpdate()->findOrFail($data->peralatan_id);
                $alatLama->increment('stok', (int) $data->jumlah);
            }

            $alatBaru = Peralatan::lockForUpdate()->findOrFail($validated['peralatan_id']);
            $jumlahBaru = (int) $validated['jumlah'];

            if ($validated['status'] === 'dipinjam') {
                if ($alatBaru->stok < $jumlahBaru) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok {$alatBaru->nama_alat} tidak mencukupi (tersedia {$alatBaru->stok} unit).",
                    ]);
                }

                $alatBaru->decrement('stok', $jumlahBaru);
                $tanggalKembali = null;
            } else {
                $tanggalKembali = $validated['tanggal_kembali'] ?: now()->toDateString();
            }

            $data->update([
                'user_id' => $userId,
                'peralatan_id' => $alatBaru->id,
                'jumlah' => $jumlahBaru,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $tanggalKembali,
                'status' => $validated['status'],
            ]);
        });
    }

    private function prosesPengembalian(TransaksiPeminjaman $transaksi): bool
    {
        $berhasil = false;

        DB::transaction(function () use ($transaksi, &$berhasil): void {
            $data = TransaksiPeminjaman::lockForUpdate()->findOrFail($transaksi->id);

            if ($data->status === 'dikembalikan') {
                return;
            }

            $peralatan = Peralatan::lockForUpdate()->findOrFail($data->peralatan_id);
            $peralatan->increment('stok', (int) $data->jumlah);

            $data->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            $berhasil = true;
        });

        return $berhasil;
    }

    private function hapusPeminjaman(TransaksiPeminjaman $transaksi): void
    {
        DB::transaction(function () use ($transaksi): void {
            $data = TransaksiPeminjaman::lockForUpdate()->findOrFail($transaksi->id);

            if ($data->status === 'dipinjam') {
                $peralatan = Peralatan::lockForUpdate()->findOrFail($data->peralatan_id);
                $peralatan->increment('stok', (int) $data->jumlah);
            }

            $data->delete();
        });
    }
}
