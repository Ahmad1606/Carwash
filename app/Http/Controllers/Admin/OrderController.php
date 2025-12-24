<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer','vehicle','staff','payment'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create', [
            'order' => new Order(['status' => 'pending']),
            'customers' => Customer::orderBy('full_name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('plate_no')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
            'staffUsers' => User::where('role', 'staff')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'vehicle_id' => $data['vehicle_id'],
                'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'status' => $data['status'],
                'total_amount' => 0,
            ]);

            $services = Service::whereIn('id', collect($data['items'])->pluck('service_id')->all())
                ->get()
                ->keyBy('id');

            $total = 0;

            foreach ($data['items'] as $item) {
                $svc = $services[$item['service_id']];
                $qty = (int) $item['qty'];
                $unit = (float) $svc->price;
                $line = round($qty * $unit, 2);

                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $svc->id,
                    'qty' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $line,
                ]);

                $total += $line;
            }

            $order->update(['total_amount' => round($total, 2)]);

            return redirect()->route('admin.orders.show', $order)->with('success', 'Order created.');
        });
    }

    public function show(Order $order)
    {
        $order->load(['customer','vehicle','staff','items.service','payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['items.service']);

        return view('admin.orders.edit', [
            'order' => $order,
            'customers' => Customer::orderBy('full_name')->get(),
            'vehicles' => Vehicle::with('customer')->orderBy('plate_no')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
            'staffUsers' => User::where('role', 'staff')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data, $order) {
            $order->update([
                'customer_id' => $data['customer_id'],
                'vehicle_id' => $data['vehicle_id'],
                'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'status' => $data['status'],
            ]);

            $order->items()->delete();

            $services = Service::whereIn('id', collect($data['items'])->pluck('service_id')->all())
                ->get()
                ->keyBy('id');

            $total = 0;

            foreach ($data['items'] as $item) {
                $svc = $services[$item['service_id']];
                $qty = (int) $item['qty'];
                $unit = (float) $svc->price;
                $line = round($qty * $unit, 2);

                $order->items()->create([
                    'service_id' => $svc->id,
                    'qty' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $line,
                ]);

                $total += $line;
            }

            $order->update(['total_amount' => round($total, 2)]);

            return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated.');
        });
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }

    public function cancel(Order $order)
    {
        $order->update(['status' => 'cancelled']);
        return redirect()->route('admin.orders.show', $order)->with('success', 'Order cancelled.');
    }
}
