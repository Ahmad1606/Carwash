@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h3 class="mb-3">Dashboard</h3>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Pending</div>
                <div class="display-6">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">In progress</div>
                <div class="display-6">{{ $inProgressCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Completed</div>
                <div class="display-6">{{ $completedCount }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
