<?php

use App\Http\Controllers\CommunicationMessageController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::apiResource('items', InventoryItemController::class);
Route::post('items/{item}/movements', [StockMovementController::class, 'store']);
Route::post('reports', [ReportController::class, 'store']);
Route::get('reports/{report}', [ReportController::class, 'show']);
Route::get('messages', [CommunicationMessageController::class, 'index']);
