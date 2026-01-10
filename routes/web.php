<?php

use App\Livewire\LocationMap;
use App\Models\Location;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', LocationMap::class)->name('home');

Route::post('/webhook/location', function (Request $request) {
    Location::create([
        'latitude' => $request->input('latitude'),
        'longitude' => $request->input('longitude'),
        'accuracy' => $request->input('accuracy'),
        'battery_level' => $request->input('battery_level'),
        'recorded_at' => now(),
    ]);

    return response()->json(['status' => 'success']);
})->middleware('throttle:60,1');
