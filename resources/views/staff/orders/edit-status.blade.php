@extends('layouts.app')

@section('title', 'Update Order Status')

@section('content')
<h3 class="mb-3">Update Status for Order #{{ $order->id }}</h3>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="mb-2"><span class="text-muted">Customer:</span> {{ $order->customer->full_name }}</div>
        <div class="mb-2"><span class="text-muted">Vehicle:</span> {{ $order->vehicle->plate_no }}</div>
        <div class="mb-2"><span class="text-muted">Current:</span> <x-order-status-badge :status="$order->status" /></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('staff.orders.status.update', $order) }}">
            @csrf @method('PATCH')

            <div class="mb-3">
                <x-input-label value="Next status" />
                <select class="form-select" name="status" id="statusSelect">
                    @foreach($nextStatuses as $st)
                        <option value="{{ $st }}" @selected(old('status')===$st)>
                            {{ str_replace('_',' ', $st) }}
                        </option>
                    @endforeach
                </select>
                @if(count($nextStatuses) === 0)
                    <div class="form-text text-danger">No further status change allowed.</div>
                @endif
            </div>

            <div class="mb-3" id="noteBox" style="display:none;">
                <x-input-label value="Completion note (required for completed)" />
                <textarea class="form-control" name="staff_note" rows="4">{{ old('staff_note') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit" @disabled(count($nextStatuses)===0)>Update</button>
                <a class="btn btn-outline-secondary" href="{{ route('staff.orders.index') }}">Back</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('statusSelect');
    const noteBox = document.getElementById('noteBox');
    const toggle = () => {
        noteBox.style.display = (select && select.value === 'completed') ? 'block' : 'none';
    };
    if (select) select.addEventListener('change', toggle);
    toggle();
});
</script>
@endsection
