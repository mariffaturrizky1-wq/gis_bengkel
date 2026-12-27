<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { background-color: #1a1a1a; color: #fff; }
        .card { background-color: #262626; border: 1px solid #3d3d3d; color: #fff; }
        .text-orange { color: #ff6600; }
        .btn-orange { background-color: #ff6600; color: #fff; }
        .btn-orange:hover { background-color: #e65c00; color: #fff; }
        #map {
            height: 500px;
            width: 100%;
            border-radius: 8px;
            z-index: 1;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold text-orange"><i class="fa-solid fa-map-location-dot"></i> Peta Lokasi Bengkel</h1>
        <p class="lead text-white-50"><?= esc($subtitle); ?></p>
        <hr class="mx-auto" style="width: 100px; border-top: 3px solid #ff6600;">
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card p-3 shadow h-100">
                <h5 class="text-orange mb-3 fw-bold"><i class="fa-solid fa-filter"></i> Filter Bengkel</h5>
                
                <div class="mb-3">
                    <label for="filterWilayah" class="form-label text-white-50">Pilih Wilayah</label>
                    <select id="filterWilayah" class="form-select bg-dark text-white border-secondary">
                        <option value="">-- Semua Wilayah --</option>
                        <?php foreach ($wilayah as $w) : ?>
                            <?php 
                                $idW    = $w['id_wilayah'] ?? $w['id'] ?? '';
                                $namaW  = $w['nama_wilayah'] ?? $w['wilayah'] ?? $w['nama'] ?? ('Wilayah #' . $idW);
                            ?>
                            <option value="<?= esc($idW); ?>"><?= esc($namaW); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filterKategori" class="form-label text-white-50">Kategori Bengkel</label>
                    <select id="filterKategori" class="form-select bg-dark text-white border-secondary">
                        <option value="">-- Semua Kategori --</option>
                        <?php foreach ($kategori as $k) : ?>
                            <?php 
                                $idK    = $k['id_kategori'] ?? $k['id'] ?? '';
                                $namaK  = $k['nama_kategori'] ?? $k['kategori'] ?? $k['nama'] ?? ('Kategori #' . $idK);
                            ?>
                            <option value="<?= esc($idK); ?>"><?= esc($namaK); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <small class="text-white-50">Total ditampilkan: <strong id="jumlahBengkel" class="text-orange">0</strong> bengkel</small>
                </div>

                <div class="mt-auto d-grid gap-2">
                    <button type="button" id="btnReset" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </button>
                    <a href="<?= base_url('auth/login'); ?>" class="btn btn-orange fw-bold">
                        <i class="fa-solid fa-right-to-bracket"></i> Login Admin
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card p-3 shadow">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const dataBengkel = <?= json_encode($bengkel ?? []); ?>;

    // Inisialisasi peta Leaflet
    const map = L.map('map').setView([-7.2506, 109.0156], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markersLayer = L.layerGroup().addTo(map);
    const filterWilayah = document.getElementById('filterWilayah');
    const filterKategori = document.getElementById('filterKategori');
    const jumlahBengkel = document.getElementById('jumlahBengkel');
    const btnReset = document.getElementById('btnReset');

    function renderMarkers(list) {
        markersLayer.clearLayers();
        const bounds = [];
        let count = 0;

        list.forEach((b) => {
            let lat = parseFloat(b.latitude ?? b.lat ?? '');
            let lng = parseFloat(b.longitude ?? b.lng ?? b.long ?? '');

            if ((isNaN(lat) || isNaN(lng)) && (b.coordinat || b.koordinat)) {
                const parts = String(b.coordinat || b.koordinat).split(',');
                if (parts.length === 2) {
                    lat = parseFloat(parts[0].trim());
                    lng = parseFloat(parts[1].trim());
                }
            }

            if (isNaN(lat) || isNaN(lng)) return;

            const nama = b.nama_bengkel ?? b.nama ?? 'Bengkel';
            const alamat = b.alamat ?? '-';
            const telp = b.no_telp ?? b.telepon ?? b.no_hp ?? '-';

            const popupContent = `
                <div style="color:#222; min-width:180px;">
                    <h6 style="margin:0 0 6px; font-weight:700; color:#ff6600;">${nama}</h6>
                    <p style="margin:0 0 4px; font-size:13px;"><strong>Alamat:</strong> ${alamat}</p>
                    <p style="margin:0; font-size:13px;"><strong>Kontak:</strong> ${telp}</p>
                </div>
            `;

            L.marker([lat, lng]).bindPopup(popupContent).addTo(markersLayer);
            bounds.push([lat, lng]);
            count++;
        });

        jumlahBengkel.textContent = count;

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
        }
    }

    function applyFilter() {
        const wVal = filterWilayah.value;
        const kVal = filterKategori.value;

        const filtered = dataBengkel.filter((b) => {
            const bWilayah = String(b.id_wilayah ?? b.wilayah_id ?? '');
            const bKategori = String(b.id_kategori ?? b.kategori_id ?? '');

            const matchW = !wVal || bWilayah === wVal;
            const matchK = !kVal || bKategori === kVal;
            return matchW && matchK;
        });

        renderMarkers(filtered);
    }

    filterWilayah.addEventListener('change', applyFilter);
    filterKategori.addEventListener('change', applyFilter);
    btnReset.addEventListener('click', () => {
        filterWilayah.value = '';
        filterKategori.value = '';
        renderMarkers(dataBengkel);
    });

    renderMarkers(dataBengkel);
</script>
</body>
</html>