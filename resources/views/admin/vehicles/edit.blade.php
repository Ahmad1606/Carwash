@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
<h3 class="mb-3">Edit Vehicle</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}">
            @csrf @method('PUT')
            @include('admin.vehicles._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.vehicles.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
