@extends('layouts.app')

@section('title', 'Service Details')

@section('content')
<h3 class="mb-3">Service Details</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Name:</span> {{ $service->name }}</div>
        <div class="mb-2"><span class="text-muted">Description:</span> {{ $service->description ?? '-' }}</div>
        <div class="mb-2"><span class="text-muted">Price:</span> {{ number_format($service->price, 2) }}</div>
        <div class="mb-2"><span class="text-muted">Duration:</span> {{ $service->duration_minutes }} min</div>
        <div class="mb-2"><span class="text-muted">Active:</span> {{ $service->is_active ? 'Yes' : 'No' }}</div>

        <a class="btn btn-outline-secondary mt-3" href="{{ route('admin.services.index') }}">Back</a>
    </div>
</div>
@endsection
