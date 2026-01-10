<?php

namespace App\Livewire;

use App\Models\Location;
use Livewire\Component;

class LocationMap extends Component
{
    public $latitude;
    public $longitude;
    public $accuracy;
    public $updatedAt;

    public function mount(): void
    {
        $this->refreshLocation();
    }

    public function refreshLocation(): void
    {
        $location = Location::query()
            ->latest('recorded_at')
            ->first();

        if ($location) {
            $this->latitude = $location->latitude;
            $this->longitude = $location->longitude;
            $this->accuracy = $location->accuracy;
            $this->updatedAt = $location->recorded_at->diffForHumans();
        }
    }

    public function render()
    {
        return view('livewire.location-map');
    }
}
