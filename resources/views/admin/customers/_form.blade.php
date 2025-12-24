@csrf

<div class="mb-3">
    <x-input-label value="Full name" />
    <x-text-input name="full_name" value="{{ old('full_name', $customer->full_name) }}" />
</div>

<div class="mb-3">
    <x-input-label value="Phone" />
    <x-text-input name="phone" value="{{ old('phone', $customer->phone) }}" />
</div>

<div class="mb-3">
    <x-input-label value="Email (optional)" />
    <x-text-input name="email" type="email" value="{{ old('email', $customer->email) }}" />
</div>
