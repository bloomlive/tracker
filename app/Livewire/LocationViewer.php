<?php

namespace App\Livewire;

use App\Models\Location;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Carbon\Carbon;

class LocationViewer extends Component
{
    public int $currentIndex = 0;

    public function mount()
    {
        $this->currentIndex = 0;
    }

    #[Computed]
    public function locations()
    {
        return Location::orderBy('recorded_at', 'desc')->get();
    }

    #[Computed]
    public function currentLocation()
    {
        return $this->locations->get($this->currentIndex);
    }

    #[Computed]
    public function updatedAt()
    {
        if (!$this->currentLocation) {
            return '';
        }

        return $this->currentLocation->recorded_at->diffForHumans();
    }

    #[Computed]
    public function formattedDate()
    {
        if (!$this->currentLocation) {
            return '';
        }

        return $this
            ->currentLocation
            ->recorded_at
            ->setTimeZone(config('app.since_apart_timezone'))
            ->format('F j, Y \a\t g:i A');
    }

    public function next()
    {
        if ($this->currentIndex < $this->locations->count() - 1) {
            $this->currentIndex++;
            $this->updateMap();
        }
    }

    public function previous()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
            $this->updateMap();
        }
    }

    public function jumpTo($index)
    {
        $index = (int)$index;
        if ($index >= 0 && $index < $this->locations->count()) {
            $this->currentIndex = $index;
            $this->updateMap();
        }
    }

    private function updateMap()
    {
        $location = $this->currentLocation;
        if ($location) {
            $this->dispatch(
                'locationUpdated',
                latitude: (float)$location->latitude,
                longitude: (float)$location->longitude,
                accuracy: (float)$location->accuracy,
            );
        }
    }

    public function render()
    {
        return view('livewire.location-viewer');
    }
}
