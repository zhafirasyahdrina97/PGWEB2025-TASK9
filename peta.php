<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Data Kecamatan</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffe6f2;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h2 {
            background-color: #ff99cc;
            color: white;
            padding: 20px 0;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 3px 10px rgba(255, 128, 191, 0.3);
        }

        .btn {
            display: inline-block;
            margin: 20px 0;
            background-color: #ff80bf;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(255, 128, 191, 0.3);
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #ff4da6;
            transform: translateY(-2px);
        }

        #map {
            height: 600px;
            width: 90%;
            margin: 0 auto 30px auto;
            border-radius: 20px;
            box-shadow: 0 6px 12px rgba(214, 51, 132, 0.2);
        }

        .leaflet-popup-content-wrapper {
            background-color: #ffe6f2;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(214, 51, 132, 0.2);
        }

        .leaflet-popup-content {
            font-family: "Poppins", sans-serif;
            color: #d63384;
            font-size: 14px;
            text-align: center;
        }

        .leaflet-popup-tip {
            background-color: #ffe6f2;
        }

        .leaflet-marker-icon {
            transition: transform 0.2s ease;
        }

        .leaflet-marker-icon:hover {
            transform: scale(1.15);
        }

        /* Styling kontrol layer */
        .leaflet-control-layers {
            border-radius: 12px;
            background-color: #fff0f6;
            border: 1px solid #ffb3d9;
            font-family: "Poppins", sans-serif;
            font-size: 13px;
        }

        .leaflet-control-layers-expanded {
            padding: 10px;
        }

        .leaflet-control-layers-list {
            text-align: left;
        }

        /* Geser tombol zoom ke kanan bawah agar seimbang */
        .leaflet-control-zoom {
            position: absolute !important;
            right: 20px !important;
            bottom: 20px !important;
        }
    </style>
</head>

<body>
    <h2>🌸 Peta Sebaran Data Kecamatan 🌸</h2>
    <a href="index.php" class="btn">← Kembali ke Tabel</a>

    <div id="map"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <?php
    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_8a";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM data_kecamatan";
    $result = $conn->query($sql);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $conn->close();
    ?>

    <script>
        // Inisialisasi peta
        var map = L.map('map', {
            center: [-7.7956, 110.3695],
            zoom: 10,
            zoomControl: false
        });

        // Tambahkan kontrol zoom di kanan bawah
        L.control.zoom({
            position: 'bottomright'
        }).addTo(map);

        // ======== Base Maps ========
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        });
        var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
        var terrain = L.tileLayer('https://stamen-tiles.a.ssl.fastly.net/terrain/{z}/{x}/{y}.jpg');
        var light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png');

        osm.addTo(map);

        // ======== Custom Icon ========
        var pinkIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/535/535239.png',
            iconSize: [34, 44],
            iconAnchor: [17, 42],
            popupAnchor: [0, -38],
            shadowUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png',
            shadowSize: [41, 41],
            shadowAnchor: [13, 41]
        });

        // ======== Layer Control ========
        var baseMaps = {
            "🌷 OpenStreetMap": osm,
            "🗺️ Esri Satellite": satellite,
            "🌾 Stamen Terrain": terrain,
            "🌸 CartoDB Light": light
        };
        L.control.layers(baseMaps, null, {
            position: 'topleft',
            collapsed: false
        }).addTo(map);

        // ======== Marker Management ========
        var markers = []; // Simpan semua marker

        function loadMarkers() {
            fetch('get_data.php') // Ambil data dari database
                .then(response => response.json())
                .then(data => {
                    // Hapus marker lama
                    markers.forEach(m => map.removeLayer(m));
                    markers = [];

                    // Tambahkan marker untuk setiap data kecamatan
                    data.forEach(function(item) {
                        if (item.latitude && item.longitude) {
                            var marker = L.marker([item.latitude, item.longitude], {
                                icon: L.icon({
                                    iconUrl: "img/pink.png", // icon marker
                                    iconSize: [32, 32], // ukuran icon
                                    iconAnchor: [16, 32], // posisi icon terhadap titik (point)
                                    popupAnchor: [0, -32], // posisi popup terhadap icon
                                    tooltipAnchor: [10, -20], // posisi tooltip terhadap icon
                                }),
                            }).addTo(map);

                            marker.bindPopup(
                                "<b>📍 " + item.kecamatan + "</b><br>" +
                                "Longitude: " + item.longitude + "<br>" +
                                "Latitude: " + item.latitude + "<br>" +
                                "Luas: " + item.luas + " km²<br>" +
                                "Penduduk: " + item.jumlah_penduduk
                            );
                        }
                    });
                })
                .catch(error => console.error('Gagal memuat data:', error));
        }

        // Panggil pertama kali saat halaman dibuka
        loadMarkers();

        // Refresh data setiap 5 detik (bisa kamu ubah waktunya)
        setInterval(loadMarkers, 5000);
    </script>

</body>

</html>