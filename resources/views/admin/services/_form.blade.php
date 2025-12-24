@csrf

<div class="mb-3">
    <x-input-label value="Name" />
    <x-text-input name="name" value="{{ old('name', $service->name) }}" />
</div>

<div class="mb-3">
    <x-input-label value="Description" />
    <textarea class="form-control" name="description" rows="3">{{ old('description', $service->description) }}</textarea>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <x-input-label value="Price" />
        <x-text-input name="price" type="number" step="0.01" value="{{ old('price', $service->price) }}" />
    </div>
    <div class="col-md-4">
        <x-input-label value="Duration (minutes)" />
        <x-text-input name="duration_minutes" type="number" value="{{ old('duration_minutes', $service->duration_minutes ?? 30) }}" />
    </div>
    <div class="col-md-4">
        <x-input-label value="Active" />
        <select class="form-select" name="is_active">
            <option value="1" @selected(old('is_active', (int)$service->is_active) === 1)>Yes</option>
            <option value="0" @selected(old('is_active', (int)$service->is_active) === 0)>No</option>
        </select>
    </div>
</div>
