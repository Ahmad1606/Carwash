@csrf

<div class="mb-3">
    <x-input-label value="Customer" />
    <select class="form-select" name="customer_id">
        @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected(old('customer_id', $vehicle->customer_id) == $c->id)>
                {{ $c->full_name }} ({{ $c->phone }})
            </option>
        @endforeach
    </select>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <x-input-label value="Plate number" />
        <x-text-input name="plate_no" value="{{ old('plate_no', $vehicle->plate_no) }}" />
    </div>
    <div class="col-md-4">
        <x-input-label value="Vehicle type" />
        <x-text-input name="vehicle_type" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" />
    </div>
    <div class="col-md-4">
        <x-input-label value="Color (optional)" />
        <x-text-input name="color" value="{{ old('color', $vehicle->color) }}" />
    </div>
</div>
