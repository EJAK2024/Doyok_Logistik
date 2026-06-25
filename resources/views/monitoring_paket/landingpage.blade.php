<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Package Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; }
        .card-stat { border: none; transition: transform 0.2s; }
        .card-stat:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
<!-- Widget Cuaca Multi-Kota -->
<!-- Widget Cuaca Pencarian Global Global -->
<div class="card shadow-sm border-0 mb-4 bg-white text-dark border-start border-primary border-4">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
            <div>
                <h5 class="mb-1 text-dark">
                    <i class="fa-solid fa-cloud-sun me-2 text-primary"></i> 
                    Pusat Analisis Cuaca & Risiko Jalur Logistik
                </h5>
                <p class="mb-0 text-muted">Pantau indikator alam global demi keamanan pengiriman logistik.</p>
            </div>
            
            <div class="position-relative" style="min-width: 280px;">
                <div class="input-group">
                    <input type="text" id="input-search-city" class="form-control border-primary" placeholder="Ketik nama kota... (ex: London)">
                    <button class="btn btn-primary" id="btn-search-city">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
                <div id="search-results" class="list-group position-absolute w-100 mt-1 shadow mt-1 d-none" style="z-index: 1050; max-height: 200px; overflow-y: auto;"></div>
            </div>
        </div>

        <div class="alert id-status-alert d-flex align-items-center mb-4 bg-light text-dark border-0" id="storm-risk-alert">
            <i class="fa-solid fa-shield-halved me-2 text-success" id="storm-icon"></i>
            <span id="storm-text">Menganalisis risiko jalur penerbangan & pelayaran...</span>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded bg-light text-center">
                    <small class="text-muted d-block mb-1"><i class="fa-solid fa-temperature-high me-1 text-danger"></i> Temperatur</small>
                    <h4 class="mb-0 fw-bold text-dark" id="weather-temp">--°C</h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded bg-light text-center">
                    <small class="text-muted d-block mb-1"><i class="fa-solid fa-droplet me-1 text-primary"></i> Curah Hujan</small>
                    <h4 class="mb-0 fw-bold text-dark" id="weather-rain">-- mm</h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded bg-light text-center">
                    <small class="text-muted d-block mb-1"><i class="fa-solid fa-wind me-1 text-info"></i> Kecepatan Angin</small>
                    <h4 class="mb-0 fw-bold text-dark" id="weather-wind">-- km/h</h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded bg-light text-center">
                    <small class="text-muted d-block mb-1"><i class="fa-solid fa-water me-1 text-secondary"></i> Kelembaban</small>
                    <h4 class="mb-0 fw-bold text-dark" id="weather-humidity">--%</h4>
                </div>
            </div>
        </div>

        <div class="mt-3 text-end">
            <small class="text-muted fw-bold" id="weather-location">Lokasi aktif: Jakarta, Indonesia</small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('input-search-city');
    const searchResults = document.getElementById('search-results');

    // 1. FUNGSI UTAMA: Ambil Komponen Cuaca Komplet & Hitung Risiko Badai
    function loadWeatherData(lat, lon, cityName) {
        // Efek loading
        document.querySelectorAll('#weather-temp, #weather-rain, #weather-wind, #weather-humidity').forEach(el => {
            el.innerHTML = '<div class="spinner-border spinner-border-sm text-secondary"></div>';
        });

        // URL API dengan tambahan parameter rain & wind_speed_10m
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
                const rain = current.rain;
                const windSpeed = current.wind_speed_10m;

                // Tampilkan ke Grid HTML
                document.getElementById('weather-temp').innerText = `${temp}°C`;
                document.getElementById('weather-humidity').innerText = `${humidity}%`;
                document.getElementById('weather-rain').innerText = `${rain} mm`;
                document.getElementById('weather-wind').innerText = `${windSpeed} km/h`;
                document.getElementById('weather-location').innerText = `Lokasi aktif: ${cityName}`;

                // ANALISIS RISIKO BADAI / ANCAMAN LOGISTIK
                const alertBox = document.getElementById('storm-risk-alert');
                const stormIcon = document.getElementById('storm-icon');
                const stormText = document.getElementById('storm-text');

                // Reset Class Alert
                alertBox.className = "alert d-flex align-items-center mb-4 border-0 ";

                if (windSpeed > 50 || (windSpeed > 35 && rain > 10)) {
                    // Risiko Tinggi Badai
                    alertBox.classList.add('bg-danger', 'text-white');
                    stormIcon.className = "fa-solid fa-triangle-exclamation me-2 text-white animate-bounce";
                    stormText.innerText = "RISIKO BADAI TINGGI: Cuaca ekstrem terdeteksi. Potensi keterlambatan pengiriman via udara/laut.";
                } else if (windSpeed > 25 || rain > 2) {
                    // Siaga / Risiko Sedang
                    alertBox.classList.add('bg-warning', 'text-dark');
                    stormIcon.className = "fa-solid fa-cloud-showers-heavy me-2 text-dark";
                    stormText.innerText = "RISIKO SEDANG: Hujan atau angin kencang di area hub. Pantau pergerakan armada logistik.";
                } else {
                    // Aman / Normal
                    alertBox.classList.add('bg-success', 'text-white');
                    stormIcon.className = "fa-solid fa-circle-check me-2 text-white";
                    stormText.innerText = "JALUR LOGISTIK AMAN: Cuaca di sekitar hub terpantau kondusif dan cerah.";
                }
            })
            .catch(error => {
                console.error("Error:", error);
            });
    }

    // Jalankan default (Jakarta) saat load pertama kali
    loadWeatherData("-6.2088", "106.8456", "Jakarta, Indonesia");

    // 2. LOGIKA AUTOCOMPLETE PENCARIAN (Geocoding API)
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
                });
        }, 500);
    });

    // 3. EVENT KETIKA HASIL PENCARIAN DIKLIK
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

    // Sembunyikan rekomendasi jika klik di luar input pencarian
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('d-none');
        }
    });
});
</script>
</body>
</html>