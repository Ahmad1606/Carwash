@extends('layouts.app')

@section('title', 'Vehicle Details')

@section('content')
<h3 class="mb-3">Vehicle Details</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Plate:</span> {{ $vehicle->plate_no }}</div>
        <div class="mb-2"><span class="text-muted">Type:</span> {{ $vehicle->vehicle_type }}</div>
        <div class="mb-2"><span class="text-muted">Color:</span> {{ $vehicle->color ?? '-' }}</div>
        <div class="mb-2"><span class="text-muted">Customer:</span> {{ $vehicle->customer->full_name }}</div>

        <a class="btn btn-outline-secondary mt-3" href="{{ route('admin.vehicles.index') }}">Back</a>
    </div>
</div>
@endsection
