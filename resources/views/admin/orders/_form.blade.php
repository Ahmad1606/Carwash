@csrf

<div class="row g-3">
    <div class="col-md-6">
        <x-input-label value="Customer" />
        <select class="form-select" name="customer_id" id="customerSelect">
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $order->customer_id) == $c->id)>
                    {{ $c->full_name }} ({{ $c->phone }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-input-label value="Vehicle" />
        <select class="form-select" name="vehicle_id" id="vehicleSelect">
            @foreach($vehicles as $v)
                <option value="{{ $v->id }}"
                        data-customer="{{ $v->customer_id }}"
                        @selected(old('vehicle_id', $order->vehicle_id) == $v->id)>
                    {{ $v->plate_no }} - {{ $v->customer->full_name }}
                </option>
            @endforeach
        </select>
        <div class="form-text">Vehicle list filters by selected customer.</div>
    </div>

    <div class="col-md-6">
        <x-input-label value="Assign staff (optional)" />
        <select class="form-select" name="assigned_staff_id">
            <option value="">Not assigned</option>
            @foreach($staffUsers as $u)
                <option value="{{ $u->id }}" @selected(old('assigned_staff_id', $order->assigned_staff_id) == $u->id)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-input-label value="Scheduled at (optional)" />
        <x-text-input name="scheduled_at" type="datetime-local"
                      value="{{ old('scheduled_at', $order->scheduled_at ? $order->scheduled_at->format('Y-m-d\TH:i') : '') }}" />
    </div>

    <div class="col-md-6">
        <x-input-label value="Status" />
        <select class="form-select" name="status">
            @foreach(['pending','in_progress','completed','cancelled'] as $st)
                <option value="{{ $st }}" @selected(old('status', $order->status) === $st)>
                    {{ str_replace('_',' ', $st) }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<hr class="my-4">

<div class="fw-bold mb-2">Order items</div>
@include('admin.orders._items')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const customerSelect = document.getElementById('customerSelect');
    const vehicleSelect = document.getElementById('vehicleSelect');

    const filterVehicles = () => {
        const cid = customerSelect.value;
        let firstVisible = null;

        Array.from(vehicleSelect.options).forEach(opt => {
            const oc = opt.dataset.customer;
            const show = !oc || oc === cid;
            opt.hidden = !show;
            if (show && !firstVisible) firstVisible = opt;
        });

        if (vehicleSelect.selectedOptions.length === 0 || vehicleSelect.selectedOptions[0].hidden) {
            if (firstVisible) vehicleSelect.value = firstVisible.value;
        }
    };

    customerSelect.addEventListener('change', filterVehicles);
    filterVehicles();
});
</script>
