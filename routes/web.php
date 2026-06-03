<?php

use App\Models\Item;
use App\Models\Report;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'items' => Item::query()->latest()->limit(10)->get(),
        'reports' => Report::query()->latest()->limit(5)->get(),
    ]);
});
