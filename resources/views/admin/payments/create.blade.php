@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<h3 class="mb-3">Record Payment for Order #{{ $order->id }}</h3>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="mb-1"><span class="text-muted">Customer:</span> {{ $order->customer->full_name }}</div>
        <div class="mb-1"><span class="text-muted">Total:</span> {{ number_format($order->total_amount, 2) }}</div>
        <div class="mb-1"><span class="text-muted">Status:</span> <x-order-status-badge :status="$order->status" /></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.payments.store', $order) }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <x-input-label value="Method" />
                    <select class="form-select" name="method">
                        <option value="cash" @selected(old('method')==='cash')>cash</option>
                        <option value="ewallet" @selected(old('method')==='ewallet')>ewallet</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <x-input-label value="Paid amount (must equal total)" />
                    <x-text-input name="paid_amount" type="number" step="0.01" value="{{ old('paid_amount', $order->total_amount) }}" />
                </div>

                <div class="col-md-4">
                    <x-input-label value="Paid at" />
                    <x-text-input name="paid_at" type="datetime-local" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" />
                </div>

                <div class="col-md-6">
                    <x-input-label value="Reference no (optional)" />
                    <x-text-input name="reference_no" value="{{ old('reference_no') }}" />
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Record</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.orders.show', $order) }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
