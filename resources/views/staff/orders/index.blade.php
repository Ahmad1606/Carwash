@extends('layouts.app')

@section('title', 'Assigned Orders')

@section('content')
<h3 class="mb-3">Assigned Orders</h3>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th>Scheduled</th>
                <th>Total</th>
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
                    <td>{{ $o->scheduled_at?->format('Y-m-d H:i') ?? '-' }}</td>
                    <td>{{ number_format($o->total_amount, 2) }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('staff.orders.show', $o) }}">View</a>
                        @if(in_array($o->status, ['pending','in_progress'], true))
                            <a class="btn btn-sm btn-primary" href="{{ route('staff.orders.status.edit', $o) }}">Update status</a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}
    </div>
</div>
@endsection
