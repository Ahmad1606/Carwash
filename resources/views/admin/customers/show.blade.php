@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<h3 class="mb-3">Customer Details</h3>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Name:</span> {{ $customer->full_name }}</div>
        <div class="mb-2"><span class="text-muted">Phone:</span> {{ $customer->phone }}</div>
        <div class="mb-2"><span class="text-muted">Email:</span> {{ $customer->email ?? '-' }}</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="fw-bold mb-2">Vehicles</div>
                <ul class="mb-0">
                    @forelse($customer->vehicles as $v)
                        <li>{{ $v->plate_no }} ({{ $v->vehicle_type }})</li>
                    @empty
                        <li class="text-muted">No vehicles</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="fw-bold mb-2">Orders</div>
                <ul class="mb-0">
                    @forelse($customer->orders as $o)
                        <li>
                            <a href="{{ route('admin.orders.show', $o) }}">Order #{{ $o->id }}</a>
                            <x-order-status-badge :status="$o->status" />
                        </li>
                    @empty
                        <li class="text-muted">No orders</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<a class="btn btn-outline-secondary mt-3" href="{{ route('admin.customers.index') }}">Back</a>
@endsection
