<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HomeAssistantService
{
    protected string $baseUrl;
    protected string $token;

    protected string $deviceName;

    public function __construct()
    {
        $this->baseUrl = config('services.homeassistant.url');
        $this->token = config('services.homeassistant.token');
        $this->deviceName = config('services.homeassistant.device_name');
    }

    public function getDeviceLocation(): ?array
    {
        $response = Http::withToken($this->token)
            ->get("{$this->baseUrl}/api/states/{$this->deviceName}");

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
