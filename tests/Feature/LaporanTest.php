<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    // ========== UJI PERTEMUAN 17: LATIHAN ==========

    public function test_halaman_laporan_latihan_dapat_diakses(): void
    {
        $response = $this->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan Kas Himpunan Mahasiswa');
        $response->assertSee('TRX-001');
    }

    public function test_filter_kategori_laporan_latihan(): void
    {
        $response = $this->get('/laporan?kategori=Pengeluaran');
        $response->assertStatus(200);
        $response->assertSee('TRX-002');
        $response->assertDontSee('TRX-001'); // Pemasukan tidak tampil
    }

    public function test_export_pdf_latihan_mode_stream(): void
    {
        $response = $this->get('/laporan/pdf?kategori=Semua&mode=stream');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_export_pdf_latihan_mode_download(): void
    {
        $response = $this->get('/laporan/pdf?kategori=Semua&mode=download');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
    }

    public function test_export_excel_csv_latihan(): void
    {
        $response = $this->get('/laporan/excel?kategori=Semua');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
    }

    // ========== UJI PERTEMUAN 17: TUGAS ==========

    public function test_halaman_laporan_tugas_perpus_dapat_diakses(): void
    {
        Buku::create([
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Pemrograman Web Laravel',
            'penulis'    => 'Septa',
            'stok'       => 10,
        ]);

        $response = $this->get('/perpus/laporan');
        $response->assertStatus(200);
        $response->assertSee('Laporan Inventaris Koleksi Buku E-Perpustakaan');
        $response->assertSee('BK001');
    }

    public function test_export_pdf_tugas_perpus(): void
    {
        Buku::create([
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Pemrograman Web Laravel',
            'penulis'    => 'Septa',
            'stok'       => 10,
        ]);

        $response = $this->get('/perpus/laporan/pdf?status=Semua&mode=stream');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_export_excel_csv_tugas_perpus(): void
    {
        Buku::create([
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Pemrograman Web Laravel',
            'penulis'    => 'Septa',
            'stok'       => 10,
        ]);

        $response = $this->get('/perpus/laporan/excel?status=Semua');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
    }
}
