<?php

namespace App\Services;

class RiskScoringService
{
    /**
     * Menghitung skor risiko gabungan (Skala 0 - 100)
     */
    public function calculate($weather, $inflation, $newsArticles)
    {
        $weatherScore = $this->analyzeWeather($weather);
        $economyScore = $this->analyzeEconomy($inflation);
        $sentimentScore = $this->analyzeSentiment($newsArticles);

        $totalScore = $weatherScore + $economyScore + $sentimentScore;

        // Tentukan kategori risiko berdasarkan total skor
        if ($totalScore >= 70) {
            $level = 'High Risk';
            $recommendation = 'Tunda pengiriman atau dialihkan ke rute alternatif. Risiko hambatan sangat tinggi.';
        } elseif ($totalScore >= 35) {
            $level = 'Medium Risk';
            $recommendation = 'Lanjutkan dengan kewaspadaan penuh. Siapkan mitigasi keterlambatan.';
        } else {
            $level = 'Low Risk';
            $recommendation = 'Jalur aman dan kondusif. Pengiriman dapat dilakukan sesuai jadwal.';
        }

        return [
            'total_risk_score' => $totalScore,
            'risk_level' => $level,
            'recommendation' => $recommendation,
            'breakdown' => [
                'weather_score' => $weatherScore,
                'economy_score' => $economyScore,
                'sentiment_score' => $sentimentScore,
            ]
        ];
    }

    /**
     * Logika Pembobotan Cuaca (Maks 35 Poin)
     */
    private function analyzeWeather($weather)
    {
        if (!$weather) return 0;

        $wind = $weather['wind_speed_kmh'] ?? 0;
        $rain = $weather['rain_mm'] ?? 0;

        if ($wind > 50 || $rain > 15) {
            return 35; // Badai/Ekstrem
        } elseif ($wind > 25 || $rain > 3) {
            return 15; // Cuaca Buruk/Waspada
        }

        return 0; // Cerah/Aman
    }

    /**
     * Logika Pembobotan Ekonomi / Inflasi (Maks 25 Poin)
     */
    private function analyzeEconomy($inflation)
    {
        if (!$inflation) return 0;

        if ($inflation > 15) {
            return 25; // Krisis / Inflasi sangat tinggi
        } elseif ($inflation > 6) {
            return 12; // Inflasi tidak stabil
        }

        return 0; // Ekonomi stabil
    }

    /**
     * Analisis Sentimen Berita Sederhana Lexicon-Based (Maks 40 Poin)
     */
    private function analyzeSentiment($articles)
    {
        if (empty($articles)) return 0;

        // Kamus kata negatif terkait gangguan logistik
        $negativeLexicon = [
            'strike', 'protest', 'delay', 'storm', 'crisis', 'closed', 'blockade', 
            'clogged', 'accident', 'congestion', 'mogok', 'demo', 'macet', 'bencana'
        ];

        $negativeCount = 0;

        foreach ($articles as $article) {
            // Gabungkan judul dan deskripsi berita, lalu ubah jadi huruf kecil
            $text = strtolower(($article['title'] ?? '') . ' ' . ($article['description'] ?? ''));
            
            // Hitung berapa banyak kata negatif yang muncul di artikel tersebut
            foreach ($negativeLexicon as $word) {
                if (str_contains($text, $word)) {
                    $negativeCount++;
                }
            }
        }

        // Tentukan skor sentimen berdasarkan jumlah kata negatif yang ditemukan
        if ($negativeCount >= 5) {
            return 40; // Banyak berita buruk / Kondisi kacau
        } elseif ($negativeCount >= 2) {
            return 20; // Ada indikasi hambatan kecil
        }

        return 0; // Berita netral atau positif
    }
}