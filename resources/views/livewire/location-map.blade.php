{{-- resources/views/livewire/location-map.blade.php --}}
<div wire:poll.300s="refreshLocation">
    <div class="mb-4">
        <p class="text-sm text-gray-600">Last updated: {{ $updatedAt }}</p>
        @if($accuracy)
            <p class="text-sm text-gray-500">Accuracy: ±{{ $accuracy }}m</p>
        @endif
    </div>

    <div id="map" style="height: 500px; width: 100%;" wire:ignore></div>

    @script
    <script>
        let map = L.map('map').setView([{{ $latitude }}, {{ $longitude }}], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([{{ $latitude }}, {{ $longitude }}]).addTo(map);
        let circle = L.circle([{{ $latitude }}, {{ $longitude }}], {
            radius: {{ $accuracy ?? 50 }},
            color: '#3b82f6',
            fillColor: '#3b82f6',
            fillOpacity: 0.2
        }).addTo(map);

        Livewire.on('locationUpdated', (data) => {
            marker.setLatLng([data.latitude, data.longitude]);
            circle.setLatLng([data.latitude, data.longitude]);
            circle.setRadius(data.accuracy || 50);
            map.setView([data.latitude, data.longitude]);
        });
    </script>
    @endscript
</div>
