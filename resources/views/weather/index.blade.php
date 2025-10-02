<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Cuaca</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('/image.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            color: #667eea;
            margin-bottom: 30px;
        }
        .search-form {
            margin-bottom: 30px;
        }
        .form-group {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #5568d3;
        }
        .weather-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            text-align: center;
        }
        .city-name {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .temperature {
            font-size: 64px;
            font-weight: bold;
            margin: 20px 0;
        }
        .description {
            font-size: 24px;
            text-transform: capitalize;
            margin-bottom: 20px;
        }
        .weather-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .detail-item {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
        }
        .detail-label {
            font-size: 14px;
            opacity: 0.9;
        }
        .detail-value {
            font-size: 20px;
            font-weight: bold;
            margin-top: 5px;
        }
        .error {
            background: #ff6b6b;
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌤️ Aplikasi Cuaca</h1>
        
        <div class="search-form">
            <form action="{{ route('weather.search') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="city" placeholder="Masukkan nama kota..." 
                           value="{{ $city ?? 'Jakarta' }}" required>
                    <button type="submit">Cari</button>
                </div>
            </form>
        </div>

        @if($weatherData['success'])
            <div class="weather-card">
                <div class="city-name">
                    {{ $weatherData['data']['name'] }}, {{ $weatherData['data']['sys']['country'] }}
                </div>
                <div class="temperature">
                    {{ round($weatherData['data']['main']['temp']) }}°C
                </div>
                <div class="description">
                    {{ $weatherData['data']['weather'][0]['description'] }}
                </div>
                
                <div class="weather-details">
                    <div class="detail-item">
                        <div class="detail-label">Terasa Seperti</div>
                        <div class="detail-value">{{ round($weatherData['data']['main']['feels_like']) }}°C</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kelembaban</div>
                        <div class="detail-value">{{ $weatherData['data']['main']['humidity'] }}%</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kecepatan Angin</div>
                        <div class="detail-value">{{ $weatherData['data']['wind']['speed'] }} m/s</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tekanan</div>
                        <div class="detail-value">{{ $weatherData['data']['main']['pressure'] }} hPa</div>
                    </div>
                </div>
            </div>
        @else
            <div class="error">
                ❌ {{ $weatherData['message'] }}
            </div>
        @endif
    </div>
</body>
</html>