@extends('maps::layouts.master')

@section('content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GIS Aceh - Badai Siklon Senyar Aceh</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v8.2.0/ol.css">

        <style>
            /* --- CSS UTAMA --- */
            html,
            body {
                height: 100%;
                margin: 0;
                padding: 0;
                font-family: 'Segoe UI', sans-serif;
                overflow: hidden;
            }

            .wrapper {
                display: flex;
                flex-direction: column;
                height: 100vh;
            }

            /* HEADER */
            .header-metallic {
                background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
                border-bottom: 1px solid #adb5bd;
                z-index: 1001;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            /* LAYOUT TENGAH */
            .main-content {
                display: flex;
                flex: 1;
                position: relative;
                overflow: hidden;
            }

            /* PETA */
            #map {
                flex-grow: 1;
                height: 100%;
                width: 100%;
                background-color: #f0f0f0;
            }

            /* SIDEBAR */
            .sidebar-right {
                width: 340px;
                background-color: white;
                border-left: 1px solid #dee2e6;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.05);
                z-index: 1000;
                display: flex;
                flex-direction: column;
                transition: margin-right 0.3s ease-in-out;
                position: relative;
            }

            .sidebar-right.collapsed {
                margin-right: -340px;
            }

            .sidebar-body {
                flex: 1;
                overflow-y: auto;
                padding: 15px;
            }

            /* TOMBOL TOGGLE SIDEBAR */
            #sidebarToggle {
                position: absolute;
                top: 20px;
                left: -45px;
                width: 45px;
                height: 45px;
                background: white;
                border: 1px solid #dee2e6;
                border-right: none;
                border-radius: 5px 0 0 5px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                z-index: 1001;
                box-shadow: -2px 1px 3px rgba(0, 0, 0, 0.1);
            }

            #sidebarToggle:hover {
                background-color: #f8f9fa;
                color: #0d6efd;
            }

            /* POPUP OVERLAY */
            .ol-popup {
                position: absolute;
                background-color: white;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
                padding: 15px;
                border-radius: 8px;
                border: 1px solid #cccccc;
                bottom: 12px;
                left: -50px;
                min-width: 280px;
                z-index: 2000;
            }

            .ol-popup:after,
            .ol-popup:before {
                top: 100%;
                border: solid transparent;
                content: " ";
                height: 0;
                width: 0;
                position: absolute;
                pointer-events: none;
            }

            .ol-popup:after {
                border-top-color: white;
                border-width: 10px;
                left: 48px;
                margin-left: -10px;
            }

            .ol-popup:before {
                border-top-color: #cccccc;
                border-width: 11px;
                left: 48px;
                margin-left: -11px;
            }

            .ol-popup-closer {
                text-decoration: none;
                position: absolute;
                top: 5px;
                right: 10px;
                color: #999;
                font-size: 1.2rem;
            }

            .ol-popup-closer:hover {
                color: red;
            }

            /* TOOLS CONTROL (Zoom Custom) */
            .map-tools {
                position: absolute;
                top: 20px;
                left: 20px;
                z-index: 1000;
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .tool-btn {
                width: 40px;
                height: 40px;
                background: white;
                border: 1px solid #ccc;
                border-radius: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 1.2rem;
                box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            }

            .tool-btn:hover {
                background-color: #e9ecef;
            }

            /* CSS KHUSUS CETAK (PRINT) */
            @media print {

                .sidebar-right,
                .header-metallic,
                .map-tools,
                #sidebarToggle {
                    display: none !important;
                }

                .wrapper,
                .main-content,
                #map {
                    height: 100vh !important;
                    width: 100vw !important;
                    margin: 0;
                }

                /* Memastikan canvas peta tercetak */
                canvas {
                    max-width: 100% !important;
                }

                body {
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>
    </head>

    <body>

        <div class="wrapper">
            <header class="navbar navbar-expand-lg header-metallic px-3 py-2">
                <a class="navbar-brand fw-bold" href="#">
                    Badai Senyar Aceh
                </a>
                <div class="ms-auto">
                    <button class="btn btn-outline-dark btn-sm" onclick="cetakPeta()">
                        <i class="bi bi-printer-fill"></i> Cetak Peta
                    </button>
                </div>
            </header>

            <div class="main-content">

                <div id="map">
                    <div class="map-tools">
                        <button class="tool-btn" id="zoomIn" title="Zoom In"><i class="bi bi-plus-lg"></i></button>
                        <button class="tool-btn" id="zoomOut" title="Zoom Out"><i class="bi bi-dash-lg"></i></button>
                        <button class="tool-btn" id="homeBtn" title="Reset Aceh"><i class="bi bi-house-door"></i></button>
                    </div>
                </div>

                <div id="popup" class="ol-popup">
                    <a href="#" id="popup-closer" class="ol-popup-closer">&times;</a>
                    <div id="popup-content"></div>
                </div>

                <aside class="sidebar-right" id="sidebar">
                    <div id="sidebarToggle" title="Buka/Tutup Sidebar">
                        <i class="bi bi-chevron-right" id="toggleIcon"></i>
                    </div>

                    <div class="p-3 border-bottom bg-light">
                        <h6 class="m-0 fw-bold">Layer & Kontrol</h6>
                    </div>

                    <div class="sidebar-body">
                        <div class="mb-4">
                            <label class="fw-bold small text-muted">Peta Dasar (Basemap)</label>
                            <select class="form-select form-select-sm" id="basemapSelect">
                                <option value="osm">OpenStreetMap</option>
                                <option value="google_road">Google Maps (Jalan)</option>
                                <option value="google_sat">Google Satellite</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold small text-muted">Layer Data</label>
                            {{-- <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="layerKabupaten" checked>
                            <label class="form-check-label small" for="layerKabupaten">Batas Kabupaten (Aceh)</label>
                        </div> --}}
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="desa" checked>
                                <label class="form-check-label small" for="layerBanjir">
                                    Desa
                                </label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="layerBanjir" checked>
                                <label class="form-check-label small" for="layerBanjir">
                                    <span class="badge bg-danger">Zona</span> Banjir
                                </label>
                            </div>
                        </div>

                        <div class="card bg-light border-0 shadow-sm">
                            <div class="card-body p-2 small">
                                {{-- <strong>Legenda:</strong>
                            <div class="d-flex align-items-center mt-2">
                                <div style="width:15px; height:15px; border:1px solid #0d6efd; background:rgba(13, 110, 253, 0.1); margin-right:8px;"></div>
                                <span>Wilayah Kabupaten</span>
                            </div> --}}
                                <div class="d-flex align-items-center mt-1">
                                    <div
                                        style="width:15px; height:15px; border:1px solid red; background:rgba(255, 0, 0, 0.3); margin-right:8px;">
                                    </div>
                                    <span>Potensi Banjir Tinggi</span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-3 p-2 small">
                            <i class="bi bi-mouse"></i> <strong>Tips:</strong>
                            <ul class="mb-0 ps-3">
                                <li>Klik wilayah untuk info.</li>
                                <li>Tahan <code>Shift</code> + Drag untuk zoom area.</li>
                            </ul>
                        </div>
                    </div>

                    <footer class="text-center p-2 border-top small text-muted bg-light">
                        &copy; 2024 GIS Aceh
                    </footer>
                </aside>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/ol@v8.2.0/dist/ol.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const map_api = '{{ $map_api }}';
                // KOORDINAT ACEH (Center)
                const acehCenter = ol.proj.fromLonLat([96.7494, 4.6951]);
                const acehZoom = 8;

                // --- 1. BASEMAP LAYERS ---
                const osmLayer = new ol.layer.Tile({
                    source: new ol.source.OSM(),
                    visible: false
                });
                const googleRoadLayer = new ol.layer.Tile({
                    source: new ol.source.XYZ({
                        url: 'https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}'
                    }),
                    visible: false
                });
                const googleSatLayer = new ol.layer.Tile({
                    source: new ol.source.XYZ({
                        url: 'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}'
                    }),
                    visible: true
                });

                // --- 2. LAYER KABUPATEN (Data GeoJSON Nasional, Filter Aceh) ---
                const styleKabupaten = new ol.style.Style({
                    fill: new ol.style.Fill({
                        color: 'rgba(13, 110, 253, 0.05)'
                    }),
                    stroke: new ol.style.Stroke({
                        color: '#0d6efd',
                        width: 1
                    }),
                    text: new ol.style.Text({
                        font: '10px Calibri,sans-serif',
                        fill: new ol.style.Fill({
                            color: '#000'
                        }),
                        stroke: new ol.style.Stroke({
                            color: '#fff',
                            width: 2
                        })
                    })
                });

                const vectorSourceKab = new ol.source.Vector({
                    url: 'https://raw.githubusercontent.com/superpikar/indonesia-geojson/master/indonesia-level-2.json',
                    format: new ol.format.GeoJSON()
                });

                const layerKabupaten = new ol.layer.Vector({
                    source: vectorSourceKab,
                    style: function(feature) {
                        styleKabupaten.getText().setText(feature.get('name'));
                        return styleKabupaten;
                    },
                    visible: true
                });
                const desa = new ol.layer.Tile({
                    layerId: 'desa',
                    source: new ol.source.TileWMS({
                        url: map_api + '/geodata_yel/wms',
                        params: {
                            LAYERS: 'geodata_yel:titik_desa',
                            TRANSPARENT: "true",
                            FORMAT: "image/png",
                            TILED: true,
                        },
                        serverType: "geoserver",
                        crossOrigin: "anonymous",
                    }),
                });

                // --- 3. LAYER POTENSI BANJIR (DARI DATABASE) ---
                const sourceBanjir = new ol.source.Vector({
                    features: []
                });

                const layerBanjir = new ol.layer.Vector({
                    source: sourceBanjir,
                    style: new ol.style.Style({
                        fill: new ol.style.Fill({
                            color: 'rgba(255, 0, 0, 0.4)'
                        }),
                        stroke: new ol.style.Stroke({
                            color: 'red',
                            width: 2
                        })
                    }),
                    zIndex: 99
                });

                // 2. Ambil Data dari Laravel API

                const apiUrl = "{{ url('/api/maps/flood-zones') }}";

                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        // Cek data masuk atau tidak
                        console.log("Data diterima:", data);

                        data.forEach(item => {
                            // PERBAIKAN 1: Gunakan 'item.koordinat' (bukan 'coordinates')
                            if (item.koordinat) {

                                // Pastikan koordinat berupa array. Dari gambar Anda, itu sudah Array,
                                // tapi jika error, uncomment baris bawah ini:
                                // const coords = typeof item.koordinat === 'string' ? JSON.parse(item.koordinat) : item.koordinat;
                                const coords = item.koordinat;

                                const feature = new ol.Feature({
                                    // OpenLayers Polygon butuh format [[[x,y], [x,y]]]
                                    // Data Anda [[x,y], [x,y]], jadi kita bungkus dengan kurung siku []
                                    geometry: new ol.geom.Polygon([coords]).transform('EPSG:4326',
                                        'EPSG:3857'),

                                    // PERBAIKAN 2: Sesuaikan nama field dengan data JSON
                                    name: item.nama_lokasi, // Sesuai gambar: nama_lokasi
                                    risk: item.resiko, // Sesuai gambar: resiko
                                    desc: item.deskripsi // Sesuai gambar: deskripsi
                                });

                                sourceBanjir.addFeature(feature);
                            }
                        });
                    })
                    .catch(err => console.error("Gagal load data banjir:", err));

                // --- 4. POPUP OVERLAY ---
                const container = document.getElementById('popup');
                const content = document.getElementById('popup-content');
                const closer = document.getElementById('popup-closer');
                const overlay = new ol.Overlay({
                    element: container,
                    autoPan: true
                });

                closer.onclick = function() {
                    overlay.setPosition(undefined);
                    closer.blur();
                    return false;
                };

                // --- 5. INISIALISASI PETA ---
                const map = new ol.Map({
                    target: 'map',
                    layers: [
                        osmLayer,
                        googleRoadLayer,
                        googleSatLayer,
                        // layerKabupaten,
                        // layerBanjir,
                        desa
                    ],
                    overlays: [overlay],
                    view: new ol.View({
                        center: acehCenter,
                        zoom: acehZoom
                    }),
                    controls: ol.control.defaults.defaults({
                        zoom: false
                    }) // Matikan zoom default, pakai custom
                });

                // Tambahkan Interaction DragZoom (Shift + Drag)
                map.addInteraction(new ol.interaction.DragZoom());

                // --- 6. LOGIKA KLIK & POPUP ---
                map.on('singleclick', function(evt) {
                    const feature = map.forEachFeatureAtPixel(evt.pixel, function(feat) {
                        return feat;
                    });

                    if (feature) {
                        const props = feature.getProperties();
                        let html = '';

                        // Cek apakah Layer Banjir atau Kabupaten
                        // Kita mengecek properti 'risk' yang kita set di Fetch tadi
                        if (props.risk) {
                            // Info Banjir
                            html = `
                        <h6 class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> ${props.name}</h6>
                        <hr class="my-1">
                        <table class="table table-sm table-borderless small mb-0">
                            <tr><td>Risiko:</td><td class="fw-bold text-danger">${props.risk}</td></tr>
                            <tr><td colspan="2">${props.desc}</td></tr>
                        </table>
                    `;
                        } else if (props.province_id === '11' || (props.id && props.id.startsWith('11'))) {
                            // Info Kabupaten (Kode Aceh = 11)
                            html = `
                        <h6 class="text-primary fw-bold"><i class="bi bi-geo-alt-fill"></i> ${props.name}</h6>
                        <hr class="my-1">
                        <p class="small mb-0">Kabupaten/Kota di Provinsi Aceh.</p>
                        <button class="btn btn-xs btn-outline-primary w-100 mt-2">Lihat Statistik</button>
                    `;
                        } else {
                            // Wilayah Luar Aceh (Opsional)
                            html = `<p class="small text-muted mb-0">Wilayah: ${props.name}</p>`;
                        }

                        content.innerHTML = html;
                        overlay.setPosition(evt.coordinate);
                    } else {
                        overlay.setPosition(undefined);
                    }
                });



                // map.addLayer(layerBanjir);
                // --- 7. FUNGSI TOOLS (ZOOM & RESET) ---
                document.getElementById('zoomIn').onclick = function() {
                    const view = map.getView();
                    view.animate({
                        zoom: view.getZoom() + 1,
                        duration: 250
                    });
                };
                document.getElementById('zoomOut').onclick = function() {
                    const view = map.getView();
                    view.animate({
                        zoom: view.getZoom() - 1,
                        duration: 250
                    });
                };
                document.getElementById('homeBtn').onclick = function() {
                    map.getView().animate({
                        center: acehCenter,
                        zoom: acehZoom,
                        duration: 500
                    });
                };

                // --- 8. LOGIKA SIDEBAR & BASEMAP ---
                const sidebar = document.getElementById('sidebar');
                const toggleBtn = document.getElementById('sidebarToggle');
                const toggleIcon = document.getElementById('toggleIcon');

                toggleBtn.onclick = function() {
                    sidebar.classList.toggle('collapsed');
                    toggleIcon.className = sidebar.classList.contains('collapsed') ? 'bi bi-chevron-left' :
                        'bi bi-chevron-right';
                    setTimeout(() => map.updateSize(), 300);
                };

                // Switch Basemap
                const baseMaps = {
                    'osm': osmLayer,
                    'google_road': googleRoadLayer,
                    'google_sat': googleSatLayer
                };
                document.getElementById('basemapSelect').onchange = function() {
                    for (let k in baseMaps) baseMaps[k].setVisible(false);
                    if (baseMaps[this.value]) baseMaps[this.value].setVisible(true);
                };

                // Toggle Layer Checkbox
                document.getElementById('desa').onchange = function() {
                    desa.setVisible(this.checked);
                };
                document.getElementById('layerBanjir').onchange = function() {
                    layerBanjir.setVisible(this.checked);
                };
            });

            // A. Siapkan Source Kosong
            // Modules/Maps/Resources/views/index.blade.php (atau file js terpisah)

            // 1. Setup Layer Kosong


            // --- 9. FUNGSI CETAK PETA ---
            function cetakPeta() {
                // Browser print akan memicu CSS @media print
                // Kita renderSync dulu agar canvas OpenLayers siap dicetak
                window.print();
            }
        </script>
    </body>

    </html>
@endsection
