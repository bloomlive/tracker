<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HomeAssistantService
{
    protected string $baseUrl;
    protected string $token;

    public function __construct()
    {
        $this->baseUrl = config('services.homeassistant.url');
        $this->token = config('services.homeassistant.token');
    }

    public function getDeviceLocation(string $entityId = 'device_tracker.daniels_iphone_work_2')
    {
        $response = Http::withToken($this->token)
            ->get("{$this->baseUrl}/api/states/{$entityId}");

        if ($response->successful()) {
            $data = $response->json();

            return [
                'latitude' => $data['attributes']['latitude'] ?? null,
                'longitude' => $data['attributes']['longitude'] ?? null,
                'accuracy' => $data['attributes']['gps_accuracy'] ?? null,
                'battery_level' => $data['attributes']['battery_level'] ?? null,
                'recorded_at' => now(),
            ];
        }

        return null;
    }
}
