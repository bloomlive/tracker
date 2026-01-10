<?php

namespace App\Livewire;

use App\Models\Location;
use Livewire\Attributes\On;
use Livewire\Component;
use Carbon\Carbon;

class LocationMap extends Component
{
    public float $latitude = 0;
    public float $longitude = 0;
    public ?float $accuracy = null;
    public string $updatedAt = '';
    public string $timeSinceBreakup = '';

    public function mount(): void
    {
        $this->refreshLocation();
    }

    #[On('refresh-location')]
    public function refreshLocation(): void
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

    public function calculateTimeSinceBreakup(): void
    {
        $breakupDate = Carbon::parse(config('app.since_apart'))
            ->shiftTimezone(config('app.since_apart_timezone'));
        $now = Carbon::now();

        $diff = $now->diff($breakupDate);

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
