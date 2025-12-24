@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<h3 class="mb-3">Payments</h3>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Paid at</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($payments as $p)
                <tr>
                    <td class="fw-semibold">#{{ $p->id }}</td>
                    <td>#{{ $p->order_id }}</td>
                    <td>{{ $p->order->customer->full_name }}</td>
                    <td>{{ $p->method }}</td>
                    <td>{{ number_format($p->paid_amount, 2) }}</td>
                    <td>{{ $p->paid_at->format('Y-m-d H:i') }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.payments.show', $p) }}">View</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $payments->links() }}
    </div>
</div>
@endsection
