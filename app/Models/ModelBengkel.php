<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelBengkel extends Model
{
    public function AllData()
    {
        return $this->db->table('tbl_bengkel')
            ->select("tbl_bengkel.*, COALESCE(NULLIF(TRIM(tbl_kategori.kategori), ''), TRIM(tbl_bengkel.kategori)) AS kategori, tbl_kategori.marker, tbl_wilayah.nama_wilayah, tbl_wilayah.warna AS warna_wilayah", false)
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_bengkel.id_kategori', 'left')
            ->join('tbl_wilayah', 'tbl_wilayah.id_wilayah = tbl_bengkel.id_wilayah', 'left')
            ->orderBy('tbl_bengkel.id_bengkel', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function InsertData($data)
    {
        $this->db->table('tbl_bengkel')->insert($data);
    }

    public function DetailData($id_bengkel)
    {
        return $this->db->table('tbl_bengkel')
            ->select("tbl_bengkel.*, COALESCE(NULLIF(TRIM(tbl_kategori.kategori), ''), TRIM(tbl_bengkel.kategori)) AS kategori, tbl_kategori.marker, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_kecamatan.nama_kecamatan, tbl_wilayah.nama_wilayah, tbl_wilayah.geojson, tbl_wilayah.warna", false)
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_bengkel.id_kategori', 'left')
            ->join('tbl_provinsi', "CONCAT(TRIM(tbl_provinsi.id_provinsi), '') = CONCAT(tbl_bengkel.id_provinsi, '')", 'left', false)
            ->join('tbl_kabupaten', "CONCAT(TRIM(tbl_kabupaten.id_kabupaten), '') = CONCAT(tbl_bengkel.id_kabupaten, '')", 'left', false)
            ->join('tbl_kecamatan', "CONCAT(TRIM(tbl_kecamatan.id_kecamatan), '') = CONCAT(tbl_bengkel.id_kecamatan, '')", 'left', false)
            ->join('tbl_wilayah', 'tbl_wilayah.id_wilayah = tbl_bengkel.id_wilayah', 'left')
            ->where('tbl_bengkel.id_bengkel', (int) $id_bengkel)
            ->get()
            ->getRowArray();
    }

    public function UpdateData($data)
    {
        $this->db->table('tbl_bengkel')
        ->where('id_bengkel', $data['id_bengkel'])
        ->update($data);
    }

    public function DeleteData($data)
    {
        $this->db->table('tbl_bengkel')
        ->where('id_bengkel', $data['id_bengkel'])
        ->delete($data);
    }


    //provinsi
    public function allProvinsi()
    {
        return $this->db->table('tbl_provinsi')
                ->orderBy('id_provinsi', 'ASC')
                ->get()->getResultArray();
    }

    public function allKabupaten($id_provinsi)
    {
        return $this->db->table('tbl_kabupaten')
                ->where('id_provinsi', $id_provinsi)
                ->get()->getResultArray();
    }

    public function allKecamatan($id_kabupaten)
    {
        return $this->db->table('tbl_kecamatan')
            ->where('id_kabupaten', $id_kabupaten)
            ->get()->getResultArray();
    }

    public function allJenjang()
{
    return $this->db->table('tbl_jenjang')
            ->orderBy('id_jenjang', 'ASC')
            ->get()->getResultArray();
}

}