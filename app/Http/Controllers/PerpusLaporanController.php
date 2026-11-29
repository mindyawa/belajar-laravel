<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Buku;

class PerpusLaporanController extends Controller
{
    // Mengambil koleksi data buku (dari database MySQL atau default fallback)
    private function ambilDataBuku($status = 'Semua')
    {
        // Pastikan ada beberapa data buku contoh di database jika masih sedikit
        if (Buku::count() < 4) {
            $contoh_buku = [
                ['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web dengan Framework Laravel', 'penulis' => 'Septa, M.Kom.', 'stok' => 15],
                ['kode_buku' => 'BK002', 'judul_buku' => 'Struktur Data dan Algoritma Modern', 'penulis' => 'Budi Raharjo', 'stok' => 8],
                ['kode_buku' => 'BK003', 'judul_buku' => 'Panduan Mahir Analisis Basis Data MySQL', 'penulis' => 'Rinaldi Munir', 'stok' => 0],
                ['kode_buku' => 'BK004', 'judul_buku' => 'Rekayasa Perangkat Lunak Praktis', 'penulis' => 'Roger S. Pressman', 'stok' => 3],
                ['kode_buku' => 'BK005', 'judul_buku' => 'Jaringan Komputer dan Keamanan Siber', 'penulis' => 'Andrew S. Tanenbaum', 'stok' => 12],
            ];

            foreach ($contoh_buku as $item) {
                Buku::firstOrCreate(['kode_buku' => $item['kode_buku']], $item);
            }
        }

        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>=', 5);
        } elseif ($status === 'Menipis') {
            $query->whereBetween('stok', [1, 4]);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get()->map(function ($item) {
            $kategori_stok = 'Habis';
            if ($item->stok >= 5) {
                $kategori_stok = 'Tersedia';
            } elseif ($item->stok > 0) {
                $kategori_stok = 'Menipis';
            }

            return [
                'id'            => $item->id,
                'kode_buku'     => $item->kode_buku,
                'judul_buku'    => $item->judul_buku,
                'penulis'       => $item->penulis,
                'stok'          => (int) $item->stok,
                'status_stok'   => $kategori_stok,
            ];
        })->toArray();
    }

    // Fungsi pembantu rekapitulasi data inventaris buku
    private function hitungRekap($buku)
    {
        $total_judul = count($buku);
        $total_stok = array_sum(array_column($buku, 'stok'));
        $tersedia = 0;
        $menipis = 0;
        $habis = 0;

        foreach ($buku as $b) {
            if ($b['status_stok'] === 'Tersedia') {
                $tersedia++;
            } elseif ($b['status_stok'] === 'Menipis') {
                $menipis++;
            } else {
                $habis++;
            }
        }

        return [
            'total_judul'    => $total_judul,
            'total_stok'     => $total_stok,
            'total_tersedia' => $tersedia,
            'total_menipis'  => $menipis,
            'total_habis'    => $habis,
        ];
    }

    // 1. Tampilan Laporan di Web (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $buku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($buku);

        return view('perpus_laporan_index', [
            'buku'         => $buku,
            'status_aktif' => $status,
            'rekap'        => $rekap,
        ]);
    }

    // 2. Export ke Dokumen PDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download'); // 'download' atau 'stream'

        $buku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($buku);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'buku'          => $buku,
            'status_aktif'  => $status,
            'rekap'         => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Koleksi-Buku-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export ke Dokumen Excel / CSV (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $buku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($buku);

        $nama_file = 'Laporan-Koleksi-Buku-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($buku, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // Header tabel laporan
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok Eksemplar', 'Status Ketersediaan'], ';');

            // Baris data koleksi buku
            $no = 1;
            foreach ($buku as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode_buku'],
                    $row['judul_buku'],
                    $row['penulis'],
                    $row['stok'],
                    $row['status_stok'],
                ], ';');
            }

            // Ringkasan Rekapitulasi di bagian bawah
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL JUDUL BUKU', $rekap['total_judul'] . ' Judul', ''], ';');
            fputcsv($handle, ['', '', '', 'TOTAL EKSEMPLAR STOK', $rekap['total_stok'] . ' Buku', ''], ';');
            fputcsv($handle, ['', '', '', 'BUKU TERSEDIA', $rekap['total_tersedia'] . ' Judul', ''], ';');
            fputcsv($handle, ['', '', '', 'BUKU STOK MENIPIS', $rekap['total_menipis'] . ' Judul', ''], ';');
            fputcsv($handle, ['', '', '', 'BUKU STOK HABIS', $rekap['total_habis'] . ' Judul', ''], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
