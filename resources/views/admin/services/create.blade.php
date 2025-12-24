@extends('layouts.app')

@section('title', 'Create Service')

@section('content')
<h3 class="mb-3">Create Service</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.services.store') }}">
            @include('admin.services._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.services.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
