@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<h3 class="mb-3">Edit Service</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf @method('PUT')
            @include('admin.services._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.services.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
