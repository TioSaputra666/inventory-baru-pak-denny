<?php

namespace App\Http\Controllers;

use App\Jobs\SendInventoryNotification;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function store(Request $request, Item $item): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $movement = DB::transaction(function () use ($item, $data) {
            $locked = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();
            $stockBefore = $locked->stock;
            $stockAfter = match ($data['type']) {
                'in' => $stockBefore + $data['quantity'],
                'out' => $stockBefore - $data['quantity'],
                'adjustment' => $data['quantity'],
            };

            if ($stockAfter < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak cukup untuk transaksi keluar.',
                ]);
            }

            $locked->update(['stock' => $stockAfter]);

            return StockMovement::query()->create([
                'item_id' => $locked->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $data['note'] ?? null,
            ]);
        });

        $freshItem = $item->fresh();

        if ($freshItem->isBelowMinimum()) {
            SendInventoryNotification::dispatch(
                'Stok minimum tercapai',
                "{$freshItem->name} tersisa {$freshItem->stock} {$freshItem->unit}.",
                ['item_id' => $freshItem->id, 'sku' => $freshItem->sku]
            )->onQueue('notifications');
        }

        return response()->json(['data' => $movement->load('item')], 201);
    }
}
