<?php

namespace App\Livewire;

use App\Models\Location;
use Livewire\Component;
use Carbon\Carbon;

class LocationMap extends Component
{
    public float $latitude = 0;
    public float $longitude = 0;
    public ?float $accuracy = null;
    public string $updatedAt = '';
    public string $timeSinceBreakup = '';

    public function mount()
    {
        $this->refreshLocation();
    }

    #[On('refresh-location')]
    public function refreshLocation()
    {
        $location = Location::query()->latest()->first();

        if ($location) {
            $this->latitude = (float) $location->latitude;
            $this->longitude = (float) $location->longitude;
            $this->accuracy = $location->accuracy ? (float) $location->accuracy : null;
            $this->updatedAt = $location->recorded_at->diffForHumans();
        } else {
            $this->updatedAt = 'No location data yet';
        }

        $this->calculateTimeSinceBreakup();
    }

    public function calculateTimeSinceBreakup()
    {
        $breakupDate = Carbon::create(2026, 1, 5, 10, 10, 0);
        $now = Carbon::now();

        $diff = $breakupDate->diff($now);

        $this->timeSinceBreakup = sprintf(
            '%d days, %d hours, %d minutes',
            $diff->days,
            $diff->h,
            $diff->i
        );
    }

    public function render()
    {
        return view('livewire.location-map');
    }
}
