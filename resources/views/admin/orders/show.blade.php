@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Order #{{ $order->id }}</h3>
    <div class="d-flex gap-2">
        @if($order->status !== 'cancelled')
            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}">
                @csrf
                <button class="btn btn-outline-danger" onclick="return confirm('Cancel order?')" type="submit">Cancel</button>
            </form>
        @endif
        <a class="btn btn-outline-primary" href="{{ route('admin.orders.edit', $order) }}">Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-2"><span class="text-muted">Customer:</span> {{ $order->customer->full_name }}</div>
                <div class="mb-2"><span class="text-muted">Vehicle:</span> {{ $order->vehicle->plate_no }} ({{ $order->vehicle->vehicle_type }})</div>
                <div class="mb-2"><span class="text-muted">Status:</span> <x-order-status-badge :status="$order->status" /></div>
                <div class="mb-2"><span class="text-muted">Scheduled:</span> {{ $order->scheduled_at?->format('Y-m-d H:i') ?? '-' }}</div>
                <div class="mb-2"><span class="text-muted">Assigned staff:</span> {{ $order->staff?->name ?? '-' }}</div>
                <div class="mb-2"><span class="text-muted">Total:</span> {{ number_format($order->total_amount, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="fw-bold mb-2">Payment</div>
                @if($order->payment)
                    <div class="mb-1"><span class="text-muted">Method:</span> {{ $order->payment->method }}</div>
                    <div class="mb-1"><span class="text-muted">Paid amount:</span> {{ number_format($order->payment->paid_amount, 2) }}</div>
                    <div class="mb-1"><span class="text-muted">Paid at:</span> {{ $order->payment->paid_at->format('Y-m-d H:i') }}</div>
                    <div class="mb-1"><span class="text-muted">Reference:</span> {{ $order->payment->reference_no ?? '-' }}</div>
                    <a class="btn btn-outline-secondary mt-2" href="{{ route('admin.payments.show', $order->payment) }}">View payment</a>
                @else
                    <div class="text-muted mb-2">No payment</div>
                    @if($order->status === 'completed')
                        <a class="btn btn-primary" href="{{ route('admin.orders.payments.create', $order) }}">Record payment</a>
                    @else
                        <div class="alert alert-warning mb-0">Payment allowed only when order is completed.</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-body table-responsive">
        <div class="fw-bold mb-2">Items</div>
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Service</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Line</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items as $it)
                <tr>
                    <td>{{ $it->service->name }}</td>
                    <td>{{ $it->qty }}</td>
                    <td>{{ number_format($it->unit_price, 2) }}</td>
                    <td>{{ number_format($it->line_total, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="text-end fw-bold">Total: {{ number_format($order->total_amount, 2) }}</div>
    </div>
</div>

@if($order->staff_note)
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <div class="fw-bold mb-2">Completion note</div>
            <div>{{ $order->staff_note }}</div>
        </div>
    </div>
@endif

<a class="btn btn-outline-secondary mt-3" href="{{ route('admin.orders.index') }}">Back</a>
@endsection
