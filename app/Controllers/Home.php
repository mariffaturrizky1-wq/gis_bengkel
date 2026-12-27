<?php

namespace App\Controllers;

use App\Models\ModelBengkel;
use App\Models\ModelKategori;
use App\Models\ModelSetting;
use App\Models\ModelWilayah;

class Home extends BaseController
{
    protected ModelSetting $ModelSetting;
    protected ModelWilayah $ModelWilayah;
    protected ModelBengkel $ModelBengkel;
    protected ModelKategori $ModelKategori;

    public function __construct()
    {
        $this->ModelSetting  = new ModelSetting();
        $this->ModelWilayah  = new ModelWilayah();
        $this->ModelBengkel  = new ModelBengkel();
        $this->ModelKategori = new ModelKategori();
    }

    /**
     * Format nilai TIME dari database.
     * Menangani format legacy "00:00:08" -> "08.00" sekaligus format standar "08:30:00" -> "08.30".
     */
    private function formatTime(?string $raw): array
    {
        $val = trim((string) $raw);
        if ($val === '') {
            return ['label' => '-', 'hour' => null];
        }

        $parts = explode(':', $val);
        if (count($parts) >= 3) {
            $h = (int) $parts[0];
            $m = (int) $parts[1];
            $s = (int) $parts[2];

            if ($h === 0 && $m === 0 && $s > 0 && $s <= 24) {
                return [
                    'label' => sprintf('%02d.00', $s),
                    'hour'  => $s,
                ];
            }

            return [
                'label' => sprintf('%02d.%02d', $h, $m),
                'hour'  => $h + ($m / 60),
            ];
        }

        if (count($parts) === 2) {
            $h = (int) $parts[0];
            $m = (int) $parts[1];
            return [
                'label' => sprintf('%02d.%02d', $h, $m),
                'hour'  => $h + ($m / 60),
            ];
        }

        return ['label' => $val, 'hour' => null];
    }

    public function index(): string
    {
        $bengkelRaw  = $this->ModelBengkel->AllData();
        $wilayahRaw  = $this->ModelWilayah->AllData();
        $kategoriRaw = $this->ModelKategori->AllData();
        $web         = $this->ModelSetting->DataWeb() ?: [
            'nama_web'          => 'GIS BENGKEL BUMIAYU',
            'coordinat_wilayah' => '-7.2539, 109.0117',
            'zoom_view'         => 13,
        ];

        $markerBaseUrl = rtrim(base_url('marker'), '/') . '/';
        $fotoBaseUrl   = rtrim(base_url('foto'), '/') . '/';

        // Peta marker dari tbl_kategori
        $kategoriMarkers = [];
        foreach ($kategoriRaw as $katRow) {
            $idKat = (int) ($katRow['id_kategori'] ?? 0);
            if ($idKat > 0 && ! empty($katRow['marker'])) {
                $kategoriMarkers[$idKat] = trim((string) $katRow['marker']);
            }
        }

        $bengkelList      = [];
        $countByWilayah   = [];
        $totalMotor       = 0;
        $totalMobil       = 0;

        foreach ($bengkelRaw as $b) {
            $rawCoord = trim((string) ($b['coordinat'] ?? $b['koordinat'] ?? ''));
            $coord    = array_map('trim', explode(',', $rawCoord));
            if (count($coord) < 2 || ! is_numeric($coord[0]) || ! is_numeric($coord[1])) {
                continue;
            }

            $lat = (float) $coord[0];
            $lng = (float) $coord[1];

            $rawKategori = trim((string) ($b['kategori'] ?? ''));
            $namaBengkel = trim((string) ($b['nama_bengkel'] ?? 'Bengkel'));
            $idKat       = (int) ($b['id_kategori'] ?? 0);

            if (stripos($rawKategori, 'motor') !== false || $idKat === 1) {
                $jenis     = 'motor';
                $katLabel  = 'Motor';
                $defMarker = 'motor.png';
                $totalMotor++;
            } elseif (stripos($rawKategori, 'mobil') !== false || $idKat === 2) {
                $jenis     = 'mobil';
                $katLabel  = 'Mobil';
                $defMarker = 'mobil.png';
                $totalMobil++;
            } elseif (preg_match('/motor|sparepart|variasi/i', $namaBengkel)) {
                $jenis     = 'motor';
                $katLabel  = 'Motor';
                $defMarker = 'motor.png';
                $totalMotor++;
            } elseif (preg_match('/mobil|\bac\b|truk/i', $namaBengkel)) {
                $jenis     = 'mobil';
                $katLabel  = 'Mobil';
                $defMarker = 'mobil.png';
                $totalMobil++;
            } else {
                $jenis     = 'lainnya';
                $katLabel  = $rawKategori !== '' ? $rawKategori : 'Umum';
                $defMarker = '';
            }

            $markerFile = trim((string) ($b['marker'] ?? ($kategoriMarkers[$idKat] ?? $defMarker)));
            $markerUrl  = ($markerFile !== '' && is_file(FCPATH . 'marker/' . $markerFile))
                ? $markerBaseUrl . rawurlencode($markerFile)
                : '';

            $fotoFile = trim((string) ($b['foto'] ?? ''));
            $fotoUrl  = ($fotoFile !== '' && is_file(FCPATH . 'foto/' . $fotoFile))
                ? $fotoBaseUrl . rawurlencode($fotoFile)
                : '';

            $bukaInfo  = $this->formatTime($b['jam_buka'] ?? null);
            $tutupInfo = $this->formatTime($b['jam_tutup'] ?? null);

            $idWilayah   = (int) ($b['id_wilayah'] ?? 0);
            $namaWilayah = trim((string) ($b['nama_wilayah'] ?? ''));
            if ($idWilayah > 0) {
                $countByWilayah[$idWilayah] = ($countByWilayah[$idWilayah] ?? 0) + 1;
            }

            $bengkelList[] = [
                'id_bengkel'      => (int) ($b['id_bengkel'] ?? 0),
                'nama_bengkel'    => $namaBengkel,
                'alamat'          => trim((string) ($b['alamat'] ?? '-')),
                'latitude'        => $lat,
                'longitude'       => $lng,
                'coordinat_label' => sprintf('%.5f, %.5f', $lat, $lng),
                'id_kategori'     => $idKat,
                'jenis'           => $jenis,
                'kategori'        => $katLabel,
                'id_wilayah'      => $idWilayah,
                'nama_wilayah'    => $namaWilayah !== '' ? $namaWilayah : 'Kecamatan Bumiayu',
                'jam_buka'        => $bukaInfo['label'],
                'jam_tutup'       => $tutupInfo['label'],
                'open_hour'       => $bukaInfo['hour'],
                'close_hour'      => $tutupInfo['hour'],
                'marker'          => $markerFile,
                'marker_url'      => $markerUrl,
                'foto'            => $fotoFile,
                'foto_url'        => $fotoUrl,
            ];
        }

        $wilayahList = [];
        foreach ($wilayahRaw as $w) {
            $idW     = (int) ($w['id_wilayah'] ?? 0);
            $geojson = json_decode((string) ($w['geojson'] ?? ''), true);
            $wilayahList[] = [
                'id_wilayah'     => $idW,
                'nama_wilayah'   => trim((string) ($w['nama_wilayah'] ?? ('Wilayah ' . $idW))),
                'warna'          => trim((string) ($w['warna'] ?? '#183B56')),
                'jumlah_bengkel' => $countByWilayah[$idW] ?? 0,
                'geojson'        => is_array($geojson) ? $geojson : null,
            ];
        }

        $data = [
            'judul'    => 'Direktori & Peta Bengkel Bumiayu',
            'page'     => 'v_home',
            'web'      => $web,
            'Wilayah'  => $wilayahList,
            'Kategori' => $kategoriRaw,
            'Bengkel'  => $bengkelList,
            'stats'    => [
                'total_bengkel' => count($bengkelList),
                'total_motor'   => $totalMotor,
                'total_mobil'   => $totalMobil,
                'total_wilayah' => count($wilayahList),
            ],
        ];

        return view('v_template_front_end', $data);
    }
}
