@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<h3 class="mb-3">Create Order</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.store') }}">
            @include('admin.orders._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
