<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:40'],
            'cottage' => ['nullable', 'string', 'max:160'],
            'arrival' => ['required', 'date', 'after_or_equal:today'],
            'departure' => ['required', 'date', 'after:arrival'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        BookingRequest::create([
            'guest_name' => $validated['name'],
            'phone' => $validated['phone'],
            'cottage' => $validated['cottage'] ?: null,
            'arrival_date' => $validated['arrival'],
            'departure_date' => $validated['departure'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'pending_review',
        ]);

        return response()->json([
            'message' => 'Заявка отправлена. Администратор свяжется с вами для подтверждения дат.',
        ], 201);
    }
}
