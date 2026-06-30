<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Package Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========== RESET & DASAR ========== */
        * { box-sizing: border-box; }
        body { 
            background-color: #f0f2f5; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* ========== SIDEBAR ========== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1d20 0%, #212529 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding: 1.5rem 1rem;
        }
        .sidebar h4 {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .sidebar .nav-link {
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 4px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #0d6efd, #0a58ca) !important;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            padding: 2rem;
            min-height: 100vh;
        }
        
        /* ========== HEADER ========== */
        .page-header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 1.5rem;
        }
        .page-header h2 {
            font-weight: 700;
            color: #1a1d20;
            margin: 0;
        }
        
        /* ========== STATISTIK KARTU ========== */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .stat-card .stat-icon {
            position: absolute;
            right: 1.5rem;
            top: 1rem;
            font-size: 2rem;
            opacity: 0.2;
        }
        .stat-card h6 {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        .stat-card h2 {
            font-weight: 700;
            margin: 0;
        }
        .stat-card.bg-primary { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
        .stat-card.bg-warning { background: linear-gradient(135deg, #ffc107, #ffb300); }
        .stat-card.bg-success { background: linear-gradient(135deg, #198754, #157347); }
        .stat-card.bg-danger { background: linear-gradient(135deg, #dc3545, #b02a37); }
        
        /* ========== CUACA ========== */
        .weather-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 1.5rem;
        }
        .weather-card .weather-header {
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 0.75rem;
            margin-bottom: 1rem;
        }
        .weather-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            transition: all 0.2s ease;
        }
        .weather-item:hover {
            background: #e9ecef;
            transform: scale(1.02);
        }
        .weather-item small {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #6c757d;
        }
        .weather-item h4 {
            font-weight: 700;
            margin: 0.25rem 0 0;
            color: #1a1d20;
        }
        
        /* ========== ALERT RISIKO ========== */
        .risk-alert {
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 5px solid transparent;
        }
        .risk-alert.bg-success {
            background: #d1e7dd !important;
            border-left-color: #198754;
            color: #0a3622;
        }
        .risk-alert.bg-warning {
            background: #fff3cd !important;
            border-left-color: #ffc107;
            color: #664d03;
        }
        .risk-alert.bg-danger {
            background: #f8d7da !important;
            border-left-color: #dc3545;
            color: #58151c;
        }
        
        /* ========== SEARCH ========== */
        .search-wrapper {
            position: relative;
            min-width: 280px;
        }
        .search-wrapper .input-group {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .search-wrapper .input-group input {
            border: none;
            padding: 0.6rem 1rem;
        }
        .search-wrapper .input-group input:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
        .search-wrapper .input-group button {
            border: none;
            padding: 0.6rem 1.2rem;
        }
        #search-results {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        #search-results .list-group-item {
            border: none;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        #search-results .list-group-item:hover {
            background: #e7f1ff;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                padding: 1rem;
            }
            .main-content {
                padding: 1rem;
            }
            .page-header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            .stat-card {
                padding: 1rem;
            }
            .stat-card .stat-icon {
                font-size: 1.5rem;
            }
            .weather-item {
                padding: 0.75rem;
            }
        }
        
        @media (max-width: 576px) {
            .stat-card h2 {
                font-size: 1.5rem;
            }
            .weather-item h4 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- ==================== SIDEBAR ==================== -->
        <div class="col-12 col-md-3 col-lg-2 sidebar text-white">
            <h4 class="text-center mb-4">
                <i class="fa-solid fa-globe-asia me-2"></i>Global Track
            </h4>
            <hr class="border-secondary">
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="#" class="nav-link active text-white">
                        <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link text-light">
                        <i class="fa-solid fa-box me-2"></i> Semua Paket
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link text-light">
                        <i class="fa-solid fa-truck-fast me-2"></i> Manifest Ekspedisi
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- ==================== MAIN CONTENT ==================== -->
        <div class="col-12 col-md-9 col-lg-10 main-content">
            
            <!-- HEADER -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center">
                <h2>
                    <i class="fa-solid fa-gauge-high me-2 text-primary"></i> Monitoring Dashboard
                </h2>
                <button id="btn-refresh" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-sync-alt me-1"></i> Refresh Data
                </button>
            </div>
            
            <!-- STATISTIK -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-primary text-white">
                        <i class="fa-solid fa-globe stat-icon"></i>
                        <h6>Total Paket Global</h6>
                        <h2 id="stat-total">
                            <span class="spinner-border spinner-border-sm text-light"></span>
                        </h2>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-warning text-dark">
                        <i class="fa-solid fa-truck stat-icon"></i>
                        <h6>Dalam Perjalanan</h6>
                        <h2 id="stat-transit">
                            <span class="spinner-border spinner-border-sm text-dark"></span>
                        </h2>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-success text-white">
                        <i class="fa-solid fa-check-circle stat-icon"></i>
                        <h6>Tiba di Tujuan</h6>
                        <h2 id="stat-delivered">
                            <span class="spinner-border spinner-border-sm text-light"></span>
                        </h2>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-danger text-white">
                        <i class="fa-solid fa-exclamation-triangle stat-icon"></i>
                        <h6>Paket Bermasalah</h6>
                        <h2 id="stat-issue">
                            <span class="spinner-border spinner-border-sm text-light"></span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4 bg-white border-start border-warning border-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark">
            <i class="fa-regular fa-newspaper me-2 text-warning"></i> Pantauan Berita Logistik
        </h5>
        <span class="badge bg-light text-dark border">Live Update</span>
    </div>
    <div class="card-body">
        <div id="news-container" class="pe-2" style="max-height: 350px; overflow-y: auto;">
            <div class="text-center py-4">
                <div class="spinner-border spinner-border-sm text-warning mb-2" role="status"></div>
                <p class="text-muted small">Memindai portal berita global...</p>
            </div>
        </div>
    </div>
</div>
            <!-- CUACA & PENCARIAN -->
            <div class="weather-card">
                <div class="weather-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-0">
                            <i class="fa-solid fa-cloud-sun me-2 text-primary"></i> 
                            Pusat Analisis Cuaca & Risiko Jalur Logistik
                        </h5>
                        <small class="text-muted">Pantau Keadaan Global Demi Keamanan Pengiriman Logistik</small>
                    </div>
                    <div class="search-wrapper w-100 w-sm-auto" style="max-width: 350px;">
                        <div class="input-group">
                            <input type="text" id="input-search-city" class="form-control" placeholder="Cari kota...">
                            <button class="btn btn-primary" id="btn-search-city">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                        <div id="search-results" class="list-group position-absolute w-100 mt-1 shadow d-none" style="z-index: 1050; max-height: 200px; overflow-y: auto;"></div>
                    </div>
                </div>
                
                <!-- RISIKO ALERT -->
                <div class="risk-alert bg-success d-flex align-items-center" id="storm-risk-alert">
                    <i class="fa-solid fa-circle-check me-2 fs-4" id="storm-icon"></i>
                    <span id="storm-text">Menganalisis risiko jalur penerbangan & pelayaran...</span>
                </div>
                
                <!-- WEATHER GRID -->
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="weather-item">
                            <small><i class="fa-solid fa-temperature-high me-1 text-danger"></i> Temperatur</small>
                            <h4 id="weather-temp">--°C</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="weather-item">
                            <small><i class="fa-solid fa-droplet me-1 text-primary"></i> Curah Hujan</small>
                            <h4 id="weather-rain">-- mm</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="weather-item">
                            <small><i class="fa-solid fa-wind me-1 text-info"></i> Kecepatan Angin</small>
                            <h4 id="weather-wind">-- km/h</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="weather-item">
                            <small><i class="fa-solid fa-water me-1 text-secondary"></i> Kelembaban</small>
                            <h4 id="weather-humidity">--%</h4>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
     <div class="mt-3 text-end">
                    <small class="text-muted fw-bold">
                        <i class="fa-solid fa-location-dot me-1"></i> 
                        <span id="weather-location">Jakarta, Indonesia</span>
                    </small>
                </div>
            </div>
            
        </div>
        <!-- END MAIN CONTENT -->
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('input-search-city');
    const searchResults = document.getElementById('search-results');

    // ========== FUNGSI UTAMA: AMBIL DATA CUACA ==========
    function loadWeatherData(lat, lon, cityName) {
        // Loading state
        document.querySelectorAll('#weather-temp, #weather-rain, #weather-wind, #weather-humidity').forEach(el => {
            el.innerHTML = '<span class="spinner-border spinner-border-sm text-secondary"></span>';
        });

        const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,rain,wind_speed_10m`;

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error("Gagal mengambil data");
                return response.json();
            })
            .then(data => {
                const current = data.current;
                
                const temp = current.temperature_2m;
                const humidity = current.relative_humidity_2m;
                const windSpeed = current.wind_speed_10m;
                const rain = current.rain;  

                // Update UI
                document.getElementById('weather-temp').innerText = `${temp}°C`;
                document.getElementById('weather-humidity').innerText = `${humidity}%`;
                document.getElementById('weather-rain').innerText = `${rain} mm`;
                document.getElementById('weather-wind').innerText = `${windSpeed} km/h`;
                document.getElementById('weather-location').innerText = cityName;

                // ========== ANALISIS RISIKO ==========
                const alertBox = document.getElementById('storm-risk-alert');
                const stormIcon = document.getElementById('storm-icon');
                const stormText = document.getElementById('storm-text');

                // Reset class
                alertBox.className = "risk-alert d-flex align-items-center";

                // LOGIKA DETEKSI RISIKO
        if (windSpeed > 50 || (windSpeed > 35 && rain > 10)) {
            // RISIKO TINGGI - Badai
            alertBox.classList.add('bg-danger');
            stormIcon.className = "fa-solid fa-triangle-exclamation me-2 fs-4";
            stormText.innerText = "⚠️ RISIKO BADAI TINGGI: Cuaca ekstrem terdeteksi...";
             }
        else if (windSpeed > 25 || rain > 2) {
        // RISIKO SEDANG - Hujan/Angin Kencang
            alertBox.classList.add('bg-warning');
            stormIcon.className = "fa-solid fa-cloud-showers-heavy me-2 fs-4";
            stormText.innerText = "🌧️ RISIKO SEDANG: Hujan atau angin kencang...";
            } 
        else {
            // AMAN - Tidak Ada Risiko
            alertBox.classList.add('bg-success');
            stormIcon.className = "fa-solid fa-circle-check me-2 fs-4";
            stormText.innerText = "✅ JALUR LOGISTIK AMAN: Cuaca di sekitar hub terpantau kondusif...";
            }
            })
            .catch(error => {
                console.error("Error:", error);
                document.getElementById('weather-temp').innerText = '--°C';
                document.getElementById('weather-humidity').innerText = '--%';
                document.getElementById('weather-rain').innerText = '-- mm';
                document.getElementById('weather-wind').innerText = '-- km/h';
            });
    }

    // Default: Banda Aceh
    loadWeatherData("5.5483", "95.3238", "Banda Aceh, Indonesia");
   
    // ========== AUTOCOMPLETE PENCARIAN ==========
    let timeout = null;
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        const query = this.value.trim();

        if (query.length < 3) {
            searchResults.classList.add('d-none');
            return;
        }

        timeout = setTimeout(() => {
            const geocodeUrl = `https://geocoding-api.open-meteo.com/v1/search?name=${query}&count=5&language=id&format=json`;

            fetch(geocodeUrl)
                .then(res => res.json())
                .then(data => {
                    if (!data.results) {
                        searchResults.innerHTML = '<div class="list-group-item text-muted">Kota tidak ditemukan</div>';
                        searchResults.classList.remove('d-none');
                        return;
                    }

                    let htmlResults = '';
                    data.results.forEach(city => {
                        const country = city.country ? `, ${city.country}` : '';
                        const admin1 = city.admin1 ? ` (${city.admin1})` : '';
                        const fullCityName = `${city.name}${admin1}${country}`;
                        
                        htmlResults += `
                            <button type="button" class="list-group-item list-group-item-action city-select-btn" 
                                data-lat="${city.latitude}" 
                                data-lon="${city.longitude}" 
                                data-name="${fullCityName}">
                                <i class="fa-solid fa-location-dot me-2 text-danger"></i>${fullCityName}
                            </button>
                        `;
                    });

                    searchResults.innerHTML = htmlResults;
                    searchResults.classList.remove('d-none');
                })
                .catch(() => {
                    searchResults.innerHTML = '<div class="list-group-item text-muted">Error fetching data</div>';
                    searchResults.classList.remove('d-none');
                });
        }, 500);
    });

    // ========== KLIK HASIL PENCARIAN ==========
    searchResults.addEventListener('click', function(e) {
        const btn = e.target.closest('.city-select-btn');
        if (!btn) return;

        const lat = btn.getAttribute('data-lat');
        const lon = btn.getAttribute('data-lon');
        const cityName = btn.getAttribute('data-name');

        searchInput.value = btn.innerText.trim();
        searchResults.classList.add('d-none');
        
        loadWeatherData(lat, lon, cityName);
    });

    // ========== TUTUP DROPDOWN ==========
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('d-none');
        }
    });
});
// Tambahkan fungsi ini di dalam document.addEventListener("DOMContentLoaded", function() { ... });

function loadNews(countryName = 'global') {
    const container = document.getElementById('news-container');
    container.innerHTML = '<div class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning mb-2"></div><p class="text-muted small">Mencari berita terbaru...</p></div>';

  fetch(`/api/news?category=logistics`)
    .then(response => response.json())
    .then(data => {
        if (data.status !== 'success' || !data.data || data.data.length === 0) {
            container.innerHTML = '<div class="alert alert-light text-center border">Tidak ada berita logistik signifikan saat ini.</div>';
            return;
        }

        let html = '<div class="list-group list-group-flush">';
        data.data.forEach(article => {
                // Memformat tanggal menjadi lebih rapi
                const date = new Date(article.published_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                
                html += `
                <a href="${article.url}" target="_blank" class="list-group-item list-group-item-action px-0 py-3 border-bottom">
                    <div class="d-flex w-100 justify-content-between mb-1">
                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem; line-height: 1.4;">${article.title}</h6>
                    </div>
                    <p class="mb-2 text-muted small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        ${article.description}
                    </p>
                    <small class="text-warning fw-bold"><i class="fa-solid fa-link me-1"></i> Baca selengkapnya</small>
                    <small class="text-muted float-end">${date}</small>
                </a>
                `;
            });
            html += '</div>';
            
            container.innerHTML = html;
        })
        .catch(error => {
            console.error("Error news:", error);
            container.innerHTML = '<div class="alert alert-danger text-center">Gagal memuat berita. Periksa koneksi atau API Key Anda.</div>';
        });
}

// Panggil fungsinya saat halaman pertama kali dibuka
loadNews();
</script>

</body>
</html>