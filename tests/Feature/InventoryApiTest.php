<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_item(): void
    {
        $response = $this->postJson('/api/items', [
            'sku' => 'SKU-001',
            'name' => 'Barang Uji',
            'unit' => 'pcs',
            'minimum_stock' => 2,
        ]);

        $response->assertCreated()->assertJsonPath('data.sku', 'SKU-001');
        $this->assertDatabaseHas('items', ['sku' => 'SKU-001']);
    }

    public function test_stock_out_cannot_make_negative_stock(): void
    {
        $item = Item::query()->create([
            'sku' => 'SKU-002',
            'name' => 'Barang Terbatas',
            'unit' => 'pcs',
            'stock' => 1,
            'minimum_stock' => 1,
        ]);

        $response = $this->postJson("/api/items/{$item->id}/movements", [
            'type' => 'out',
            'quantity' => 2,
        ]);

        $response->assertUnprocessable();
    }
}
