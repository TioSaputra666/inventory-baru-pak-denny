<?php

use App\Jobs\GenerateInventoryReport;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    GenerateInventoryReport::dispatch('daily-summary')->onQueue('reports');
})->dailyAt('23:30');
