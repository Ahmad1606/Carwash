@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Vehicles</h3>
    <a class="btn btn-primary" href="{{ route('admin.vehicles.create') }}">Create</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Plate</th>
                <th>Type</th>
                <th>Color</th>
                <th>Customer</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($vehicles as $v)
                <tr>
                    <td class="fw-semibold">{{ $v->plate_no }}</td>
                    <td>{{ $v->vehicle_type }}</td>
                    <td>{{ $v->color ?? '-' }}</td>
                    <td>{{ $v->customer->full_name }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.vehicles.show', $v) }}">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.vehicles.edit', $v) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('admin.vehicles.destroy', $v) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $vehicles->links() }}
    </div>
</div>
@endsection
