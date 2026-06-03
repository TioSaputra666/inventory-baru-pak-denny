<?php

namespace App\Http\Controllers;

use App\Models\CommunicationMessage;
use Illuminate\Http\JsonResponse;

class CommunicationMessageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => CommunicationMessage::query()->latest()->paginate(20),
        ]);
    }
}
