<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;

class OrderStatusApiController extends Controller
{
    public function update(UpdateOrderStatusRequest $request, Order $order)
    {
        if ((int)$order->assigned_staff_id !== (int)auth()->id()) {
            abort(403);
        }

        $newStatus = $request->input('status');

        $allowed = match ($order->status) {
            'pending' => ['in_progress'],
            'in_progress' => ['completed'],
            default => [],
        };

        if (!in_array($newStatus, $allowed, true)) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }

        $payload = ['status' => $newStatus];

        if ($newStatus === 'completed') {
            $payload['staff_note'] = $request->input('staff_note');
        }

        $order->update($payload);

        return new OrderResource($order->load(['items.service','customer','vehicle']));
    }
}
