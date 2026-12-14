<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Laboratorium',
            'email' => 'admin@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        $theo = User::factory()->create([
            'name' => 'Aurelio Theodhore Riyanto',
            'email' => 'theo@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $budi = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $proyektor = Peralatan::create([
            'kode_alat' => 'ALT-001',
            'nama_alat' => 'Proyektor Epson',
            'kategori' => 'Presentasi',
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        $kamera = Peralatan::create([
            'kode_alat' => 'ALT-002',
            'nama_alat' => 'Kamera DSLR Canon',
            'kategori' => 'Fotografi',
            'stok' => 3,
            'kondisi' => 'baik',
        ]);

        $mikrofon = Peralatan::create([
            'kode_alat' => 'ALT-003',
            'nama_alat' => 'Mikrofon Wireless',
            'kategori' => 'Audio',
            'stok' => 8,
            'kondisi' => 'baik',
        ]);

        $multimeter = Peralatan::create([
            'kode_alat' => 'ALT-004',
            'nama_alat' => 'Multimeter Digital',
            'kategori' => 'Elektronika',
            'stok' => 6,
            'kondisi' => 'baik',
        ]);

        Peralatan::create([
            'kode_alat' => 'ALT-005',
            'nama_alat' => 'Solder Listrik',
            'kategori' => 'Elektronika',
            'stok' => 4,
            'kondisi' => 'rusak_ringan',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $theo->id,
            'peralatan_id' => $kamera->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-12',
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $theo->id,
            'peralatan_id' => $multimeter->id,
            'jumlah' => 1,
            'tanggal_pinjam' => '2026-12-05',
            'tanggal_kembali' => '2026-12-09',
            'status' => 'dikembalikan',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $budi->id,
            'peralatan_id' => $proyektor->id,
            'jumlah' => 1,
            'tanggal_pinjam' => '2026-12-13',
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $budi->id,
            'peralatan_id' => $mikrofon->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-01',
            'tanggal_kembali' => '2026-12-04',
            'status' => 'dikembalikan',
        ]);
    }
}
