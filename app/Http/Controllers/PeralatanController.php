<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeralatanController extends Controller
{
    // Halaman admin: kelola semua peralatan
    public function index(): View
    {
        $peralatan = Peralatan::orderBy('id')->get();

        return view('peralatan.index', compact('peralatan'));
    }

    // Halaman anggota: melihat katalog alat yang tersedia (read-only)
    public function katalog(): View
    {
        $peralatan = Peralatan::orderBy('nama_alat')->get();

        return view('anggota.peralatan', compact('peralatan'));
    }

    public function create(): View
    {
        return view('peralatan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:32', 'unique:peralatan,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak_ringan'])],
        ]);

        Peralatan::create($validated);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan): View
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat' => [
                'required',
                'string',
                'max:32',
                Rule::unique('peralatan', 'kode_alat')->ignore($peralatan->id),
            ],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak_ringan'])],
        ]);

        $peralatan->update($validated);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan): RedirectResponse
    {
        if ($peralatan->transaksiPeminjaman()->exists()) {
            return redirect()->route('peralatan.index')
                ->with('error', 'Peralatan tidak bisa dihapus karena masih dipakai di data transaksi.');
        }

        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }
}
