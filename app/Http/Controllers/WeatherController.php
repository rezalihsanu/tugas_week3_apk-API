<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    protected $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    public function index()
    {
        $weatherData = $this->weatherService->getWeather('Jakarta');
        
        return view('weather.index', compact('weatherData'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:100'
        ]);

        $city = $request->input('city');
        $weatherData = $this->weatherService->getWeather($city);
        
        return view('weather.index', compact('weatherData', 'city'));
    }
}