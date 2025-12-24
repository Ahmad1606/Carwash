@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
<h3 class="mb-3">Edit Order #{{ $order->id }}</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf @method('PUT')
            @include('admin.orders._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.orders.show', $order) }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
