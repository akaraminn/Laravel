<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Cache::flush();

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 29.3,
                    'relative_humidity_2m' => 74,
                    'weather_code' => 1,
                    'wind_speed_10m' => 8.2,
                    'time' => '2026-02-27T08:00',
                ],
            ], 200),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('WeatherCritic');
        $response->assertSee('Cuaca Setiap Daerah');
        $response->assertSee('Surabaya');
        $response->assertSee('29.3');
    }

    public function test_weather_search_filters_city_cards(): void
    {
        Cache::flush();

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 29.3,
                    'relative_humidity_2m' => 74,
                    'weather_code' => 1,
                    'wind_speed_10m' => 8.2,
                    'time' => '2026-02-27T08:00',
                ],
            ], 200),
        ]);

        $response = $this->get('/?q=Malang');

        $response->assertStatus(200);
        $response->assertSee('Malang');
        $response->assertDontSee('<h3>Surabaya</h3>', false);
    }

    public function test_the_application_still_loads_when_weather_api_times_out(): void
    {
        Cache::flush();

        Http::fake(function () {
            throw new \Illuminate\Http\Client\ConnectionException('Timeout');
        });

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Data tidak tersedia');
    }
}
