<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    // Data buku contoh yang dipakai di beberapa pengujian
    private function buatBuku($stok)
    {
        return Buku::create([
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Pemrograman Web Laravel',
            'penulis'    => 'Septa',
            'stok'       => $stok,
        ]);
    }

    // ========== 1. POSITIVE TEST (Skenario Normal) ==========

    public function test_halaman_peminjaman_dapat_diakses(): void
    {
        $this->buatBuku(5);

        $response = $this->get('/perpus/peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Simulasi Peminjaman Buku');
        $response->assertSee('Pemrograman Web Laravel');
    }

    public function test_peminjaman_normal_mengurangi_stok(): void
    {
        $buku = $this->buatBuku(5);

        $response = $this->followingRedirects()->post('/perpus/peminjaman/' . $buku->id, ['jumlah' => 2]);

        $response->assertStatus(200);
        $response->assertSee('Sisa stok: 3');
        $this->assertDatabaseHas('bukus', ['id' => $buku->id, 'stok' => 3]);
    }

    public function test_halaman_katalog_mata_kuliah_dapat_diakses(): void
    {
        $response = $this->get('/matakuliah');

        $response->assertStatus(200);
        $response->assertSee('Katalog Mata Kuliah Teknik Informatika');
    }

    public function test_registrasi_menyimpan_role_dengan_benar(): void
    {
        $this->post('/perpus/register', [
            'name'     => 'Pustakawan Uji',
            'email'    => 'pustakawan@kampus.ac.id',
            'password' => 'rahasia123',
            'role'     => 'pustakawan',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'pustakawan@kampus.ac.id',
            'role'  => 'pustakawan',
        ]);
    }

    public function test_pustakawan_dapat_membuka_kelola_buku(): void
    {
        $user = User::factory()->create(['role' => 'pustakawan']);

        $response = $this->actingAs($user)->get('/perpus/kelola-buku');

        $response->assertStatus(200);
        $response->assertSee('Halaman Kelola Koleksi Buku');
    }

    // ========== 2. EXCEPTION TEST (Penanganan Error) ==========

    public function test_error_handling_saat_stok_habis(): void
    {
        $buku = $this->buatBuku(0);

        $response = $this->followingRedirects()->post('/perpus/peminjaman/' . $buku->id, ['jumlah' => 1]);

        $response->assertStatus(200);
        $response->assertSee('sudah habis');
    }

    public function test_error_handling_saat_jumlah_pinjam_tidak_valid(): void
    {
        $buku = $this->buatBuku(5);

        $response = $this->followingRedirects()->post('/perpus/peminjaman/' . $buku->id, ['jumlah' => -3]);

        $response->assertStatus(200);
        $response->assertSee('Jumlah pinjam harus minimal 1 buku');
        $this->assertDatabaseHas('bukus', ['id' => $buku->id, 'stok' => 5]);
    }

    public function test_error_handling_saat_jumlah_melebihi_stok(): void
    {
        $buku = $this->buatBuku(2);

        $response = $this->followingRedirects()->post('/perpus/peminjaman/' . $buku->id, ['jumlah' => 10]);

        $response->assertStatus(200);
        $response->assertSee('melebihi stok tersedia');
        $this->assertDatabaseHas('bukus', ['id' => $buku->id, 'stok' => 2]);
    }

    // ========== 3. NEGATIVE TEST (Data Tidak Ditemukan / Akses Ditolak) ==========

    public function test_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->post('/perpus/peminjaman/99999', ['jumlah' => 1]);

        $response->assertStatus(404);
    }

    public function test_url_palsu_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/halaman-yang-tidak-ada');

        $response->assertStatus(404);
    }

    public function test_tamu_diarahkan_ke_login_perpus(): void
    {
        $response = $this->get('/perpus/dashboard');

        $response->assertRedirect('/perpus/login');
    }

    public function test_anggota_ditolak_membuka_kelola_buku(): void
    {
        $user = User::factory()->create(['role' => 'anggota']);

        $response = $this->actingAs($user)->get('/perpus/kelola-buku');

        $response->assertStatus(403);
    }
}