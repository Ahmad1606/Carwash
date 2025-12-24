@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<h3 class="mb-3">Order #{{ $order->id }}</h3>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Customer:</span> {{ $order->customer->full_name }}</div>
        <div class="mb-2"><span class="text-muted">Vehicle:</span> {{ $order->vehicle->plate_no }} ({{ $order->vehicle->vehicle_type }})</div>
        <div class="mb-2"><span class="text-muted">Status:</span> <x-order-status-badge :status="$order->status" /></div>
        <div class="mb-2"><span class="text-muted">Scheduled:</span> {{ $order->scheduled_at?->format('Y-m-d H:i') ?? '-' }}</div>
        <div class="mb-2"><span class="text-muted">Total:</span> {{ number_format($order->total_amount, 2) }}</div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <div class="fw-bold mb-2">Items</div>
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Service</th>
                <th>Qty</th>
                <th>Line</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items as $it)
                <tr>
                    <td>{{ $it->service->name }}</td>
                    <td>{{ $it->qty }}</td>
                    <td>{{ number_format($it->line_total, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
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

<div class="mt-3 d-flex gap-2">
    @if(in_array($order->status, ['pending','in_progress'], true))
        <a class="btn btn-primary" href="{{ route('staff.orders.status.edit', $order) }}">Update status</a>
    @endif
    <a class="btn btn-outline-secondary" href="{{ route('staff.orders.index') }}">Back</a>
</div>
@endsection
