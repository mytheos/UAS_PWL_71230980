<?php

namespace Tests\Feature;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UasPeminjamanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/anggota/dashboard')->assertRedirect('/login');
        $this->get('/peralatan')->assertRedirect('/login');
        $this->get('/laporan/pdf')->assertRedirect('/login');
    }

    public function test_registrasi_breeze_otomatis_menetapkan_peran_anggota(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@lab.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'peran' => 'admin',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'baru@lab.test')->firstOrFail();
        $this->assertSame('anggota', $user->peran);
    }

    public function test_login_dan_redirect_dashboard_sesuai_peran(): void
    {
        $admin = User::factory()->create([
            'email' => 'uji.admin@lab.test',
            'password' => Hash::make('rahasia123'),
            'peran' => 'admin',
        ]);

        $anggota = User::factory()->create([
            'email' => 'uji.anggota@lab.test',
            'password' => Hash::make('rahasia123'),
            'peran' => 'anggota',
        ]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');
        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['email' => $anggota->email, 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');
        $this->actingAs($anggota)->get('/dashboard')->assertRedirect('/anggota/dashboard');
    }

    public function test_pembatasan_halaman_rbac_antara_admin_dan_anggota(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $anggota = User::factory()->create(['peran' => 'anggota']);
        $alat = Peralatan::factory()->create();

        // Anggota dilarang membuka halaman khusus Admin
        $this->actingAs($anggota)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($anggota)->get('/peralatan')->assertForbidden();
        $this->actingAs($anggota)->get('/peralatan/create')->assertForbidden();
        $this->actingAs($anggota)->get("/peralatan/{$alat->id}/edit")->assertForbidden();
        $this->actingAs($anggota)->get('/admin/transaksi')->assertForbidden();

        // Anggota boleh membuka halaman khusus Anggota
        $this->actingAs($anggota)->get('/anggota/dashboard')->assertOk();
        $this->actingAs($anggota)->get('/anggota/peralatan')->assertOk();
        $this->actingAs($anggota)->get('/anggota/transaksi')->assertOk();

        // Admin dilarang membuka halaman khusus Anggota, dan boleh membuka halaman Admin
        $this->actingAs($admin)->get('/anggota/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/anggota/peralatan')->assertForbidden();
        $this->actingAs($admin)->get('/anggota/transaksi')->assertForbidden();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/peralatan')->assertOk();
        $this->actingAs($admin)->get('/admin/transaksi')->assertOk();
    }

    public function test_admin_dapat_melakukan_crud_peralatan(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);

        $this->actingAs($admin)->post('/peralatan', [
            'kode_alat' => 'ALT-TEST01',
            'nama_alat' => 'Logic Analyzer',
            'kategori' => 'Elektronika',
            'stok' => 8,
            'kondisi' => 'baik',
        ])->assertRedirect('/peralatan');

        $alat = Peralatan::where('kode_alat', 'ALT-TEST01')->firstOrFail();

        $this->actingAs($admin)->put("/peralatan/{$alat->id}", [
            'kode_alat' => 'ALT-TEST01',
            'nama_alat' => 'Logic Analyzer Pro',
            'kategori' => 'Elektronika',
            'stok' => 12,
            'kondisi' => 'rusak_ringan',
        ])->assertRedirect('/peralatan');

        $alat->refresh();
        $this->assertSame('Logic Analyzer Pro', $alat->nama_alat);
        $this->assertSame(12, $alat->stok);
        $this->assertSame('rusak_ringan', $alat->kondisi);

        $this->actingAs($admin)->delete("/peralatan/{$alat->id}")->assertRedirect('/peralatan');
        $this->assertDatabaseMissing('peralatan', ['id' => $alat->id]);
    }

    public function test_kepemilikan_data_melindungi_transaksi_anggota_lain(): void
    {
        $anggotaA = User::factory()->create(['peran' => 'anggota']);
        $anggotaB = User::factory()->create(['peran' => 'anggota']);
        $alat = Peralatan::factory()->create(['stok' => 10]);

        $transaksiB = TransaksiPeminjaman::create([
            'user_id' => $anggotaB->id,
            'peralatan_id' => $alat->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-14',
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($anggotaA)->get('/anggota/transaksi')
            ->assertOk()
            ->assertDontSee($anggotaB->name);

        $this->actingAs($anggotaA)->get("/anggota/transaksi/{$transaksiB->id}/edit")->assertForbidden();
        $this->actingAs($anggotaA)->patch("/anggota/transaksi/{$transaksiB->id}/kembalikan")->assertForbidden();
        $this->actingAs($anggotaA)->delete("/anggota/transaksi/{$transaksiB->id}")->assertForbidden();
    }

    public function test_integritas_stok_pada_pinjam_ubah_kembalikan_dan_hapus(): void
    {
        $anggota = User::factory()->create(['peran' => 'anggota']);
        $alat1 = Peralatan::factory()->create(['stok' => 10]);
        $alat2 = Peralatan::factory()->create(['stok' => 6]);

        // Gagal jika jumlah melebihi stok
        $this->actingAs($anggota)->post('/anggota/transaksi', [
            'peralatan_id' => $alat1->id,
            'jumlah' => 15,
            'tanggal_pinjam' => '2026-12-14',
        ])->assertSessionHasErrors('jumlah');
        $this->assertSame(10, $alat1->fresh()->stok);

        // Pinjam 3 unit alat1 -> stok menjadi 7
        $this->actingAs($anggota)->post('/anggota/transaksi', [
            'peralatan_id' => $alat1->id,
            'jumlah' => 3,
            'tanggal_pinjam' => '2026-12-14',
        ])->assertRedirect('/anggota/transaksi');
        $this->assertSame(7, $alat1->fresh()->stok);

        $transaksi = TransaksiPeminjaman::where('user_id', $anggota->id)
            ->where('peralatan_id', $alat1->id)
            ->latest('id')
            ->firstOrFail();

        // Ubah ke alat2 sejumlah 2 unit -> stok alat1 kembali 10, alat2 menjadi 4
        $this->actingAs($anggota)->put("/anggota/transaksi/{$transaksi->id}", [
            'peralatan_id' => $alat2->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-14',
            'status' => 'dipinjam',
        ])->assertRedirect('/anggota/transaksi');
        $this->assertSame(10, $alat1->fresh()->stok);
        $this->assertSame(4, $alat2->fresh()->stok);

        // Kembalikan alat2 -> status dikembalikan, stok alat2 kembali 6
        $this->actingAs($anggota)->patch("/anggota/transaksi/{$transaksi->id}/kembalikan")
            ->assertRedirect('/anggota/transaksi');
        $this->assertSame('dikembalikan', $transaksi->fresh()->status);
        $this->assertNotNull($transaksi->fresh()->tanggal_kembali);
        $this->assertSame(6, $alat2->fresh()->stok);

        // Pinjam lalu hapus saat status dipinjam -> stok kembali pulih
        $this->actingAs($anggota)->post('/anggota/transaksi', [
            'peralatan_id' => $alat2->id,
            'jumlah' => 4,
            'tanggal_pinjam' => '2026-12-14',
        ])->assertRedirect('/anggota/transaksi');
        $this->assertSame(2, $alat2->fresh()->stok);

        $transaksiBaru = TransaksiPeminjaman::where('user_id', $anggota->id)
            ->where('peralatan_id', $alat2->id)
            ->where('status', 'dipinjam')
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($anggota)->delete("/anggota/transaksi/{$transaksiBaru->id}")
            ->assertRedirect('/anggota/transaksi');
        $this->assertSame(6, $alat2->fresh()->stok);
    }

    public function test_laporan_pdf_dompdf_dapat_dihasilkan(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $anggota = User::factory()->create(['peran' => 'anggota']);

        $resAdmin = $this->actingAs($admin)->get('/laporan/pdf');
        $resAdmin->assertOk();
        $resAdmin->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $resAdmin->getContent());

        $resAnggota = $this->actingAs($anggota)->get('/laporan/pdf?download=1');
        $resAnggota->assertOk();
        $resAnggota->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $resAnggota->getContent());
    }
}
