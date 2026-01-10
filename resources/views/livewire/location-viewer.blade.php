<div class="min-h-screen bg-gradient-to-br from-slate-50 to-purple-50 flex flex-col">
    {{-- Compact Header --}}
    <div class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-4 max-w-4xl">
            <h1 class="text-2xl md:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 mb-3">
                Location History Viewer
            </h1>

            @if($this->currentLocation)
                <div class="space-y-2 text-gray-700 text-sm md:text-base">
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-l-4 border-purple-500 p-3 rounded-r">
                        <p class="text-sm md:text-base mb-2">
                            <span class="font-semibold text-purple-700">{{ $this->formattedDate }}</span>
                        </p>
                        <div class="grid grid-cols-2 gap-3 text-xs md:text-sm">
                            <div>
                                <span class="text-gray-600">Latitude:</span>
                                <span class="font-mono font-semibold text-purple-700 ml-1">{{ $this->currentLocation->latitude }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Longitude:</span>
                                <span class="font-mono font-semibold text-purple-700 ml-1">{{ $this->currentLocation->longitude }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Battery:</span>
                                <span class="font-semibold text-pink-600 ml-1">{{ $this->currentLocation->battery_level }}%</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Accuracy:</span>
                                <span class="font-semibold text-pink-600 ml-1">±{{ $this->currentLocation->accuracy }}m</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Status Info --}}
                <div class="mt-3 flex flex-wrap gap-2 text-xs">
                    <div class="inline-flex items-center bg-purple-100 text-purple-800 px-3 py-1 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $this->updatedAt }}
                    </div>

                    <div class="inline-flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                        Location {{ $currentIndex + 1 }} of {{ $this->locations->count() }}
                    </div>

                    <div class="inline-flex items-center bg-pink-100 text-pink-800 px-3 py-1 rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        {{ $this->currentLocation->battery_level }}% Battery
                    </div>
                </div>
            @endif

            {{-- Navigation Controls --}}
            <div class="mt-4 flex items-center gap-3">
                <button
                    wire:click="previous"
                    @disabled($currentIndex === 0)
                    class="flex-shrink-0 px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 disabled:from-gray-300 disabled:to-gray-400 disabled:cursor-not-allowed transition-all shadow-md hover:shadow-lg font-medium text-sm"
                >
                    ← Previous
                </button>

                {{-- Timeline Slider --}}
                <div class="flex-1">
                    <input
                        type="range"
                        min="0"
                        max="{{ max(0, $this->locations->count() - 1) }}"
                        value="{{ $currentIndex }}"
                        wire:change="jumpTo($event.target.value)"
                        class="w-full h-2 bg-gradient-to-r from-purple-200 to-pink-200 rounded-lg appearance-none cursor-pointer slider"
                        style="outline: none;"
                    >
                    <div class="flex justify-between text-xs text-gray-500 mt-1 px-1">
                        <span>Newest</span>
                        <span>Oldest</span>
                    </div>
                </div>

                <button
                    wire:click="next"
                    @disabled($currentIndex === $this->locations->count() - 1)
                    class="flex-shrink-0 px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 disabled:from-gray-300 disabled:to-gray-400 disabled:cursor-not-allowed transition-all shadow-md hover:shadow-lg font-medium text-sm"
                >
                    Next →
                </button>
            </div>
        </div>
    </div>

    {{-- Map fills remaining space --}}
    <div class="flex-1 relative">
        <div id="map" class="absolute inset-0 w-full h-full" wire:ignore></div>
    </div>

    @script
    <script>
        let map, marker, circle;

        function initMap() {
            @if($this->currentLocation)
            const initialLat = parseFloat({{ $this->currentLocation->latitude }});
            const initialLng = parseFloat({{ $this->currentLocation->longitude }});
            const initialAccuracy = parseFloat({{ $this->currentLocation->accuracy ?? 50 }});
            @else
            const initialLat = 59.437;
            const initialLng = 24.7536;
            const initialAccuracy = 50;
            @endif

                map = L.map('map').setView([initialLat, initialLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Custom heart marker
            const heartIcon = L.divIcon({
                html: '<div style="font-size: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">📍</div>',
                className: '',
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });

            marker = L.marker([initialLat, initialLng], { icon: heartIcon }).addTo(map);

            circle = L.circle([initialLat, initialLng], {
                radius: initialAccuracy,
                color: '#9333ea',
                fillColor: '#c084fc',
                fillOpacity: 0.15,
                weight: 2
            }).addTo(map);

            // Add popup
            marker.bindPopup(`<div style='text-align: center;'><b>📍 Location</b><br/><small>{{ $this->updatedAt }}</small></div>`);

            // Ensure map renders properly
            setTimeout(() => {
                map.invalidateSize();
            }, 100);

            console.log('Map initialized');
        }

        // Listen for location updates
        Livewire.on('locationUpdated', (event) => {
            console.log('Location updated:', event);

            const lat = parseFloat(event.latitude);
            const lng = parseFloat(event.longitude);
            const accuracy = parseFloat(event.accuracy || 50);

            if (marker && circle && map) {
                marker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
                circle.setRadius(accuracy);
                map.setView([lat, lng], map.getZoom());

                console.log('Marker moved to:', lat, lng);
            }
        });

        // Initialize on component load
        Livewire.hook('component.init', ({ component, cleanup }) => {
            initMap();
        });

        // Add keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                @this.previous();
            } else if (e.key === 'ArrowRight') {
                @this.next();
            }
        });
    </script>
    @endscript

    <style>
        /* Custom slider styling */
        input[type="range"].slider::-webkit-slider-thumb {
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(to right, #9333ea, #ec4899);
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        input[type="range"].slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(to right, #9333ea, #ec4899);
            cursor: pointer;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
    </style>
</div>
