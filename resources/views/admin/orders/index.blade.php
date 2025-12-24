@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Orders</h3>
    <a class="btn btn-primary" href="{{ route('admin.orders.create') }}">Create</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th>Total</th>
                <th>Staff</th>
                <th>Payment</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $o)
                <tr>
                    <td class="fw-semibold">#{{ $o->id }}</td>
                    <td>{{ $o->customer->full_name }}</td>
                    <td>{{ $o->vehicle->plate_no }}</td>
                    <td><x-order-status-badge :status="$o->status" /></td>
                    <td>{{ number_format($o->total_amount, 2) }}</td>
                    <td>{{ $o->staff?->name ?? '-' }}</td>
                    <td>
                        @if($o->payment)
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-secondary">Unpaid</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.show', $o) }}">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.edit', $o) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('admin.orders.destroy', $o) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}
    </div>
</div>
@endsection
