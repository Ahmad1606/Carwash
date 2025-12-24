<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.customer')->latest()->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        $order->load(['customer','vehicle','payment']);

        return view('admin.payments.create', [
            'order' => $order,
        ]);
    }

    public function store(StorePaymentRequest $request, Order $order)
    {
        $data = $request->validated();

        Payment::create([
            'order_id' => $order->id,
            'method' => $data['method'],
            'paid_amount' => $data['paid_amount'],
            'paid_at' => $data['paid_at'],
            'reference_no' => $data['reference_no'] ?? null,
        ]);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Payment recorded.');
    }

    public function show(Payment $payment)
    {
        $payment->load('order.customer','order.vehicle');
        return view('admin.payments.show', compact('payment'));
    }
}
