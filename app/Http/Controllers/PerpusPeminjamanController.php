<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPeminjamanController extends Controller
{
    // GET /perpus/peminjaman -> daftar buku yang bisa dipinjam
    public function index(Request $request)
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        // DEBUGGING: buka /perpus/peminjaman?debug=1 untuk melihat isi data mentah
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG'  => 'Memeriksa data buku dari database sebelum ditampilkan',
                'jumlah_buku' => $bukus->count(),
                'data_buku'   => $bukus->toArray()
            ]);
        }

        return view('perpus_peminjaman', [
            'bukus' => $bukus
        ]);
    }

    // POST /perpus/peminjaman/{id} -> proses pinjam buku
    public function pinjam(Request $request, $id)
    {
        // 1. Data tidak ditemukan -> 404
        $buku = Buku::find($id);

        if (!$buku) {
            Log::warning("Percobaan pinjam buku dengan ID tidak terdaftar: " . $id);
            abort(404, "Buku dengan ID {$id} tidak ditemukan di katalog perpustakaan.");
        }

        $jumlah = (int) $request->input('jumlah', 0);

        // 2. Error handling dengan try-catch
        try {
            if ($jumlah <= 0) {
                throw new \Exception("Jumlah pinjam harus minimal 1 buku.");
            }

            if ($buku->stok <= 0) {
                throw new \Exception("Stok buku {$buku->judul_buku} sudah habis. Buku tidak dapat dipinjam.");
            }

            if ($jumlah > $buku->stok) {
                throw new \Exception("Jumlah pinjam ({$jumlah}) melebihi stok tersedia ({$buku->stok}).");
            }

            $buku->stok = $buku->stok - $jumlah;
            $buku->save();

            Log::info("Peminjaman berhasil untuk buku ID {$id}", ['jumlah' => $jumlah, 'sisa_stok' => $buku->stok]);

            return redirect('/perpus/peminjaman')->with('sukses', "Berhasil meminjam {$jumlah} buku {$buku->judul_buku}. Sisa stok: {$buku->stok}.");

        } catch (\Throwable $e) {

            Log::error("Error peminjaman buku ID {$id}: " . $e->getMessage());

            return redirect('/perpus/peminjaman')->with('error', $e->getMessage());
        }
    }
}