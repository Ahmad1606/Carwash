@extends('layouts.app')

@section('title', 'Create Vehicle')

@section('content')
<h3 class="mb-3">Create Vehicle</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.vehicles.store') }}">
            @include('admin.vehicles._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.vehicles.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
