{{-- resources/views/livewire/location-map.blade.php --}}
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-purple-50 flex flex-col">
    {{-- Compact Header --}}
    <div class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-4 max-w-4xl">
            <h1 class="text-2xl md:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 mb-3">
                Where is {{config('app.your_name')}}?
            </h1>

            <div class="space-y-2 text-gray-700 text-sm md:text-base">
                <p class="text-xs md:text-sm text-gray-600">
                    Built with Laravel, Livewire & Home Assistant. Real-time location tracking every 5 minutes.
                </p>
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-l-4 border-purple-500 p-3 rounded-r">
                    <p class="italic text-sm md:text-base">
                        For <span class="font-semibold text-pink-600">{{ config('app.partner_name') }}</span>, the love of my life.
                        We've been apart for <span class="font-mono font-semibold text-purple-700 block sm:inline mt-1 sm:mt-0">{{ $timeSinceBreakup }}</span>.
                    </p>
                </div>

                <p class="text-xs md:text-sm text-gray-600">
                    I promised you'd always know where to find me. I'm here, waiting, hoping we'll be together again one day.
                </p>
            </div>

            {{-- Compact Status Info --}}
            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                <div class="inline-flex items-center bg-purple-100 text-purple-800 px-3 py-1 rounded-full">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ $updatedAt }}
                </div>

                @if($accuracy)
                    <div class="inline-flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                        ±{{ $accuracy }}m
                    </div>
                @endif

                <div class="inline-flex items-center bg-green-100 text-green-800 px-3 py-1 rounded-full">
                    <span class="relative flex h-2 w-2 mr-1.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    Live
                </div>
            </div>
        </div>
    </div>

    {{-- Map fills remaining space --}}
    <div class="flex-1 relative">
        <div id="map" class="absolute inset-0 w-full h-full" wire:ignore></div>
    </div>

    @script
    <script>
        let map = L.map('map').setView([{{ $latitude }}, {{ $longitude }}], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Custom heart marker
        const heartIcon = L.divIcon({
            html: '<div style="font-size: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">❤️</div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 32]
        });

        let marker = L.marker([{{ $latitude }}, {{ $longitude }}], { icon: heartIcon }).addTo(map);

        let circle = L.circle([{{ $latitude }}, {{ $longitude }}], {
            radius: {{ $accuracy ?? 50 }},
            color: '#9333ea',
            fillColor: '#c084fc',
            fillOpacity: 0.15,
            weight: 2
        }).addTo(map);

        // Add popup
        marker.bindPopup("<div style='text-align: center;'><b>❤️ Daniel is here</b><br/><small>{{ $updatedAt }}</small></div>");

        Livewire.on('locationUpdated', (data) => {
            marker.setLatLng([data.latitude, data.longitude]);
            circle.setLatLng([data.latitude, data.longitude]);
            circle.setRadius(data.accuracy || 50);
            map.setView([data.latitude, data.longitude]);
        });

        // Ensure map renders properly
        setTimeout(() => {
            map.invalidateSize();
        }, 100);
    </script>
    @endscript
</div>
