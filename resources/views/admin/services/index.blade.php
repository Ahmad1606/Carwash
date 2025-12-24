@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Services</h3>
    <a class="btn btn-primary" href="{{ route('admin.services.create') }}">Create</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Active</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($services as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ number_format($s->price, 2) }}</td>
                    <td>{{ $s->duration_minutes }} min</td>
                    <td>
                        <span class="badge bg-{{ $s->is_active ? 'success' : 'secondary' }}">
                            {{ $s->is_active ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.services.show', $s) }}">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.services.edit', $s) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('admin.services.destroy', $s) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $services->links() }}
    </div>
</div>
@endsection
