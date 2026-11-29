<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber laboratorium disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Andi Pratama, S.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i5, Proyektor, AC, Papan Tulis, VS Code & XAMPP'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'PC Core i5, Router & Switch Cisco, Kabel LAN, Crimping Tools'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Multimedia & Desain',
            'penanggung_jawab' => 'Dewi Lestari, S.Ds.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i7, Pen Tablet, Adobe Creative Suite, Monitor 24 inci'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Budi Santoso, M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i5, MySQL, PostgreSQL, Proyektor, AC'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Kecerdasan Buatan',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'PC Core i9 + GPU RTX, Python, Jupyter Notebook, AC'
        ]
    ];

    // Method 1: Mengambil seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu lab berdasarkan kode (misal: LAB01)
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Memfilter lab berdasarkan status ('Tersedia' / 'Maintenance')
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            // stripos agar kata 'Maintenance' cocok dengan 'Sedang Maintenance'
            if (stripos($lab['status'], $status) !== false) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}