<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Panggil Model Laboratorium agar bisa digunakan di Controller ini
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Halaman utama: semua lab (/laboratorium)
    public function index()
    {
        // 1. Ambil seluruh data dari Model
        $labs = Laboratorium::ambilSemuaLab();

        // 2. Hitung total unit PC keseluruhan
        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Kirim ke View 'lab_index.blade.php'
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer',
            'data_lab'      => $labs,
            'total_pc'      => $total_pc,
            'filter_aktif'  => 'Semua'
        ]);
    }

    // Halaman detail satu lab (/laboratorium/detail/{kode})
    public function detail($kode)
    {
        // 1. Cari data lab ke Model berdasarkan kode dari URL
        $lab = Laboratorium::cariKodeLab($kode);

        // 2. Jika tidak ditemukan, tampilkan 404
        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        // 3. Kirim ke View 'lab_detail.blade.php'
        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Halaman filter status (/laboratorium/status/{status?})
    public function statusLab($status = 'Tersedia')
    {
        // 1. Minta Model memfilter data berdasarkan status dari URL
        $labs = Laboratorium::filterBerdasarkanStatus($status);

        // 2. Hitung total unit PC dari hasil filter
        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Kirim kembali ke View 'lab_index.blade.php'
        return view('lab_index', [
            'judul_halaman' => 'Laboratorium dengan Status: ' . $status,
            'data_lab'      => $labs,
            'total_pc'      => $total_pc,
            'filter_aktif'  => $status
        ]);
    }
}