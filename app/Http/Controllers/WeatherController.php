<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class WeatherController extends Controller
{
    private bool $weatherApiUnavailable = false;

    /**
     * @var array<int, array{name: string, latitude: float, longitude: float}>
     */
    private const EAST_JAVA_CITIES = [
        ['name' => 'Surabaya', 'latitude' => -7.2575, 'longitude' => 112.7521],
        ['name' => 'Malang', 'latitude' => -7.9839, 'longitude' => 112.6214],
        ['name' => 'Kediri', 'latitude' => -7.8167, 'longitude' => 112.0167],
        ['name' => 'Madiun', 'latitude' => -7.6298, 'longitude' => 111.5239],
        ['name' => 'Jember', 'latitude' => -8.1724, 'longitude' => 113.7009],
        ['name' => 'Banyuwangi', 'latitude' => -8.2192, 'longitude' => 114.3691],
        ['name' => 'Probolinggo', 'latitude' => -7.7543, 'longitude' => 113.2159],
        ['name' => 'Pasuruan', 'latitude' => -7.6453, 'longitude' => 112.9075],
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $weatherByCity = Cache::remember('east_java_weather', now()->addMinutes(10), function () {
            $weatherByCity = [];

            foreach (self::EAST_JAVA_CITIES as $city) {
                $weatherByCity[] = $this->fetchCurrentWeather($city);
            }

            return $weatherByCity;
        });

        if ($search !== '') {
            $weatherByCity = collect($weatherByCity)
                ->filter(fn (array $weather) => str_contains(strtolower($weather['city']), strtolower($search)))
                ->values()
                ->all();
        }

        $visibleCities = collect($weatherByCity)->pluck('city')->all();
        $comments = collect();

        if (Schema::hasTable('comments')) {
            $query = Comment::with('user')->latest();

            if (Schema::hasColumn('comments', 'city')) {
                $query->whereIn('city', $visibleCities);
            }

            $comments = $query->get()->groupBy(fn (Comment $comment) => $comment->city ?? 'Surabaya');
        }

        return view('weather.index', [
            'weatherByCity' => $weatherByCity,
            'generatedAt' => now('Asia/Jakarta'),
            'commentsByCity' => $comments,
            'search' => $search,
        ]);
    }

    /**
     * @param array{name: string, latitude: float, longitude: float} $city
     * @return array{
     *     city: string,
     *     temperature: float|null,
     *     humidity: float|null,
     *     wind: float|null,
     *     observed_at: string|null,
     *     condition: string
     * }
     */
    private function fetchCurrentWeather(array $city): array
    {
        if ($this->weatherApiUnavailable) {
            return $this->unavailableWeather($city['name']);
        }

        try {
            $response = Http::connectTimeout(3)->timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $city['latitude'],
                'longitude' => $city['longitude'],
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'Asia/Jakarta',
            ]);
        } catch (\Throwable) {
            $this->weatherApiUnavailable = true;

            return $this->unavailableWeather($city['name']);
        }

        if ($response->failed()) {
            return $this->unavailableWeather($city['name']);
        }

        $current = $response->json('current', []);

        return [
            'city' => $city['name'],
            'temperature' => $current['temperature_2m'] ?? null,
            'humidity' => $current['relative_humidity_2m'] ?? null,
            'wind' => $current['wind_speed_10m'] ?? null,
            'observed_at' => $current['time'] ?? null,
            'condition' => $this->weatherCodeToLabel((int) ($current['weather_code'] ?? -1)),
        ];
    }

    /**
     * @return array{
     *     city: string,
     *     temperature: float|null,
     *     humidity: float|null,
     *     wind: float|null,
     *     observed_at: string|null,
     *     condition: string
     * }
     */
    private function unavailableWeather(string $cityName): array
    {
        return [
            'city' => $cityName,
            'temperature' => null,
            'humidity' => null,
            'wind' => null,
            'observed_at' => null,
            'condition' => 'Data tidak tersedia',
        ];
    }

    private function weatherCodeToLabel(int $code): string
    {
        return match (true) {
            $code === 0 => 'Cerah',
            in_array($code, [1, 2, 3], true) => 'Berawan',
            in_array($code, [45, 48], true) => 'Berkabut',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Gerimis',
            in_array($code, [61, 63, 65, 66, 67, 80, 81, 82], true) => 'Hujan',
            in_array($code, [71, 73, 75, 77, 85, 86], true) => 'Salju',
            in_array($code, [95, 96, 99], true) => 'Badai petir',
            default => 'Tidak diketahui',
        };
    }
}
