<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'latitude',
        'longitude',
        'accuracy',
        'battery_level',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'accuracy' => 'decimal:2',
        'battery_level' => 'integer',
        'recorded_at' => 'datetime',
    ];

    /**
     * Get the latest location
     */
    public static function latest(): ?self
    {
        return static::query()
            ->orderBy('recorded_at', 'desc')
            ->first();
    }

    /**
     * Get location history for a specific time period
     */
    public static function history(int $hours = 24): \Illuminate\Database\Eloquent\Collection
    {
        return static::query()
            ->where('recorded_at', '>=', now()->subHours($hours))
            ->orderBy('recorded_at', 'desc')
            ->get();
    }

    /**
     * Clean up old location records
     */
    public static function cleanup(int $daysToKeep = 30): int
    {
        return static::query()
            ->where('recorded_at', '<', now()->subDays($daysToKeep))
            ->delete();
    }

    /**
     * Get coordinates as array [lat, lng]
     */
    public function getCoordinatesAttribute(): array
    {
        return [
            'lat' => (float) $this->latitude,
            'lng' => (float) $this->longitude,
        ];
    }

    /**
     * Get Google Maps URL
     */
    public function getGoogleMapsUrlAttribute(): string
    {
        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    /**
     * Calculate distance from another location in kilometers
     */
    public function distanceFrom(float $lat, float $lng): float
    {
        $earthRadius = 6371; // km

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($latFrom) * cos($latTo) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
