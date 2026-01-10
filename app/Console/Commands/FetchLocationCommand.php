<?php

namespace App\Console\Commands;

use App\Models\Location;
use App\Services\HomeAssistantService;
use Illuminate\Console\Command;

class FetchLocationCommand extends Command
{
    protected $signature = 'location:fetch';
    protected $description = 'Fetch current location from Home Assistant';

    public function handle(HomeAssistantService $service): void
    {
        $locationData = $service->getDeviceLocation();

        if ($locationData && $locationData['latitude'] && $locationData['longitude']) {
            Location::create($locationData);
            $this->info('Location updated successfully');
        } else {
            $this->error('Failed to fetch location');
        }
    }
}
