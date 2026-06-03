<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateInventoryReport;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['nullable', 'string', 'max:80'],
            'requested_by' => ['nullable', 'string', 'max:120'],
        ]);

        $report = Report::query()->create([
            'type' => $data['type'] ?? 'inventory-summary',
            'status' => 'queued',
            'requested_by' => $data['requested_by'] ?? 'system',
        ]);

        GenerateInventoryReport::dispatch($report->type, $report->id)->onQueue('reports');

        return response()->json(['data' => $report], 202);
    }

    public function show(Report $report): JsonResponse
    {
        return response()->json(['data' => $report]);
    }
}
