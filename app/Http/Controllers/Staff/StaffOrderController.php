<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;

class StaffOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer','vehicle','items.service'])
            ->where('assigned_staff_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('staff.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->ensureAssigned($order);

        $order->load(['customer','vehicle','items.service','payment']);
        return view('staff.orders.show', compact('order'));
    }

    public function editStatus(Order $order)
    {
        $this->ensureAssigned($order);

        return view('staff.orders.edit-status', [
            'order' => $order->load(['customer','vehicle','items.service']),
            'nextStatuses' => $this->nextStatuses($order->status),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $this->ensureAssigned($order);

        $newStatus = $request->input('status');
        $allowed = $this->nextStatuses($order->status);

        if (!in_array($newStatus, $allowed, true)) {
            return back()->withErrors(['status' => 'Invalid status transition.'])->withInput();
        }

        $payload = ['status' => $newStatus];

        if ($newStatus === 'completed') {
            $payload['staff_note'] = $request->input('staff_note');
        }

        $order->update($payload);

        return redirect()->route('staff.orders.index')->with('success', 'Order updated.');
    }

    private function ensureAssigned(Order $order): void
    {
        if ((int)$order->assigned_staff_id !== (int)auth()->id()) {
            abort(403);
        }
    }

    private function nextStatuses(string $current): array
    {
        return match ($current) {
            'pending' => ['in_progress'],
            'in_progress' => ['completed'],
            default => [],
        };
    }
}
