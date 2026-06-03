<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class InventoryItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Item::query()->latest()->paginate(20),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['stock'] ??= 0;
        $data['minimum_stock'] ??= 0;

        $item = Item::query()->create($data);

        return response()->json(['data' => $item], 201);
    }

    public function show(Item $item): JsonResponse
    {
        return response()->json([
            'data' => $item->load(['movements' => fn ($query) => $query->latest()->limit(20)]),
        ]);
    }

    public function update(Request $request, Item $item): JsonResponse
    {
        $data = $request->validate([
            'sku' => ['sometimes', 'string', 'max:50', Rule::unique('items', 'sku')->ignore($item)],
            'name' => ['sometimes', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'unit' => ['sometimes', 'string', 'max:30'],
            'minimum_stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item->update($data);

        return response()->json(['data' => $item->fresh()]);
    }

    public function destroy(Item $item): Response
    {
        $item->delete();

        return response()->noContent();
    }
}
