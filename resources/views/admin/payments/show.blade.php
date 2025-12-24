@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
<h3 class="mb-3">Payment #{{ $payment->id }}</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Order:</span> <a href="{{ route('admin.orders.show', $payment->order) }}">#{{ $payment->order_id }}</a></div>
        <div class="mb-2"><span class="text-muted">Customer:</span> {{ $payment->order->customer->full_name }}</div>
        <div class="mb-2"><span class="text-muted">Method:</span> {{ $payment->method }}</div>
        <div class="mb-2"><span class="text-muted">Amount:</span> {{ number_format($payment->paid_amount, 2) }}</div>
        <div class="mb-2"><span class="text-muted">Paid at:</span> {{ $payment->paid_at->format('Y-m-d H:i') }}</div>
        <div class="mb-2"><span class="text-muted">Reference:</span> {{ $payment->reference_no ?? '-' }}</div>

        <a class="btn btn-outline-secondary mt-3" href="{{ route('admin.payments.index') }}">Back</a>
    </div>
</div>
@endsection
