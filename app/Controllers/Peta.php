<?php

namespace App\Controllers;

class Peta extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Ambil data bengkel, wilayah, dan kategori langsung dari tabel database
        $bengkel  = $db->table('tbl_bengkel')->get()->getResultArray();
        $wilayah  = $db->table('tbl_wilayah')->get()->getResultArray();
        $kategori = $db->table('tbl_kategori')->get()->getResultArray();

        $data = [
            'title'    => 'Peta Persebaran - GIS Bengkel Online',
            'subtitle' => 'Sistem Pemetaan Lokasi Bengkel Resmi & Umum secara Real-Time',
            'wilayah'  => $wilayah,
            'kategori' => !empty($kategori) ? $kategori : [
                ['id_kategori' => 1, 'nama_kategori' => 'Motor'],
                ['id_kategori' => 2, 'nama_kategori' => 'Mobil'],
            ],
            'bengkel'  => $bengkel,
        ];

        return view('peta/index', $data);
    }
}