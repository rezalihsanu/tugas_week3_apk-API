<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = env('OPENWEATHER_API_KEY');
        $this->apiUrl = env('OPENWEATHER_API_URL');
    }

    public function getWeather($city = 'Jakarta')
    {
        try {
            $response = Http::get($this->apiUrl, [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric', // Untuk Celsius
                'lang' => 'id' // Bahasa Indonesia
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mengambil data cuaca'
            ];

        } catch (\Exception $e) {
            Log::error('Weather API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }
}