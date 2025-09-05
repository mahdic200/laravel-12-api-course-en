<?php

use Illuminate\Support\Facades\Route;

Route::get("/", fn() => response()->json([
    'data' => [
        'id' => 1,
        'first_name' => 'user 1',
        'last_name' => 'user 1 last name',
        'email' => 'user1@gmail.com',
        'phone' => '+334823847383',
        'created_at' => now()->subWeek(),
        'updated_at' => now(),
    ]
], 200));
