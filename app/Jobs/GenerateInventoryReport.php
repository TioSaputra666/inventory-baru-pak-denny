<?php

namespace App\Jobs;

use App\Models\Item;
use App\Models\Report;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateInventoryReport implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $type = 'inventory-summary',
        public ?int $reportId = null,
    ) {
    }

    public function handle(): void
    {
        $report = $this->reportId
            ? Report::query()->find($this->reportId)
            : Report::query()->create([
                'type' => $this->type,
                'status' => 'processing',
                'requested_by' => 'scheduler',
            ]);

        if (! $report) {
            return;
        }

        $report->update(['status' => 'processing']);

        $rows = Item::query()
            ->orderBy('name')
            ->get(['sku', 'name', 'unit', 'stock', 'minimum_stock'])
            ->map(fn (Item $item) => [
                $item->sku,
                $item->name,
                $item->unit,
                $item->stock,
                $item->minimum_stock,
                $item->isBelowMinimum() ? 'LOW' : 'OK',
            ]);

        $csv = collect([['SKU', 'Nama', 'Satuan', 'Stok', 'Stok Minimum', 'Status']])
            ->merge($rows)
            ->map(fn (array $row) => collect($row)->map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"')->implode(','))
            ->implode("\n");

        $path = 'reports/inventory-'.now()->format('Ymd-His').'.csv';
        Storage::disk(env('REPORT_DISK', 'local'))->put($path, $csv."\n");

        $report->update([
            'status' => 'finished',
            'file_path' => $path,
            'meta' => ['item_count' => $rows->count()],
        ]);

        SendInventoryNotification::dispatch(
            'Laporan inventory selesai',
            "Laporan {$report->type} tersedia di {$path}.",
            ['report_id' => $report->id, 'file_path' => $path],
        )->onQueue('notifications');
    }
}
