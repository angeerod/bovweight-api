<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::post('/estimate', function (Request $request) {
    $validated = $request->validate([
        'height_cm' => 'required|numeric|min:1',
        'length_cm' => 'required|numeric|min:1',
        'girth_cm'  => 'required|numeric|min:1',
    ]);

    $weight = (($validated['girth_cm'] ** 2) * $validated['length_cm']) / 10800;

    return response()->json([
        'estimated_weight_kg' => round($weight, 2),
    ]);
});
