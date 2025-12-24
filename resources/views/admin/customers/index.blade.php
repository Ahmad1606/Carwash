@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Customers</h3>
    <a class="btn btn-primary" href="{{ route('admin.customers.create') }}">Create</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($customers as $c)
                <tr>
                    <td>{{ $c->full_name }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>{{ $c->email ?? '-' }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.customers.show', $c) }}">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.customers.edit', $c) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('admin.customers.destroy', $c) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $customers->links() }}
    </div>
</div>
@endsection
