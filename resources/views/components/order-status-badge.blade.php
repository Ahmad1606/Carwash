@props(['status'])

@php
    $map = [
        'pending' => 'secondary',
        'in_progress' => 'warning',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];
    $cls = $map[$status] ?? 'secondary';
@endphp

<span class="badge bg-{{ $cls }}">{{ str_replace('_',' ', $status) }}</span>
