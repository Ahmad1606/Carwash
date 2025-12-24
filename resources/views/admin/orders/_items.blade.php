@php
    $oldItems = old('items');
    $existing = isset($order) ? $order->items : collect();
    $rows = is_array($oldItems) ? $oldItems : $existing->map(fn($it) => ['service_id' => $it->service_id, 'qty' => $it->qty])->toArray();
    if (count($rows) === 0) $rows = [['service_id' => '', 'qty' => 1]];
@endphp

<div class="table-responsive">
    <table class="table align-middle" id="itemsTable">
        <thead>
        <tr>
            <th style="width:55%">Service</th>
            <th style="width:15%">Qty</th>
            <th style="width:15%">Unit</th>
            <th style="width:15%">Line</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($rows as $idx => $row)
            <tr>
                <td>
                    <select class="form-select service-select" name="items[{{ $idx }}][service_id]">
                        <option value="">Select service</option>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}"
                                    data-price="{{ $s->price }}"
                                    @selected(($row['service_id'] ?? '') == $s->id)>
                                {{ $s->name }} ({{ number_format($s->price, 2) }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input class="form-control qty-input" type="number" min="1" name="items[{{ $idx }}][qty]" value="{{ $row['qty'] ?? 1 }}">
                </td>
                <td>
                    <input class="form-control unit-input" type="text" readonly value="">
                </td>
                <td>
                    <input class="form-control line-input" type="text" readonly value="">
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-row">Remove</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <button type="button" class="btn btn-outline-primary" id="addRow">Add Service</button>
    <div class="fw-bold">
        Total: <span id="totalAmount">0.00</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const table = document.getElementById('itemsTable').querySelector('tbody');
    const totalEl = document.getElementById('totalAmount');
    const addBtn = document.getElementById('addRow');

    const recalc = () => {
        let total = 0;
        table.querySelectorAll('tr').forEach(tr => {
            const sel = tr.querySelector('.service-select');
            const qty = parseInt(tr.querySelector('.qty-input').value || '1', 10);
            const opt = sel.options[sel.selectedIndex];
            const unit = opt ? parseFloat(opt.dataset.price || '0') : 0;
            const line = unit * qty;

            tr.querySelector('.unit-input').value = unit.toFixed(2);
            tr.querySelector('.line-input').value = line.toFixed(2);
            total += line;
        });
        totalEl.textContent = total.toFixed(2);
    };

    const reindexNames = () => {
        const rows = Array.from(table.querySelectorAll('tr'));
        rows.forEach((tr, idx) => {
            tr.querySelector('.service-select').name = `items[${idx}][service_id]`;
            tr.querySelector('.qty-input').name = `items[${idx}][qty]`;
        });
    };

    table.addEventListener('change', (e) => {
        if (e.target.classList.contains('service-select')) recalc();
    });
    table.addEventListener('input', (e) => {
        if (e.target.classList.contains('qty-input')) recalc();
    });
    table.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr').remove();
            reindexNames();
            recalc();
        }
    });

    addBtn.addEventListener('click', () => {
        const idx = table.querySelectorAll('tr').length;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select class="form-select service-select" name="items[${idx}][service_id]">
                    <option value="">Select service</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" data-price="{{ $s->price }}">
                            {{ $s->name }} ({{ number_format($s->price, 2) }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input class="form-control qty-input" type="number" min="1" name="items[${idx}][qty]" value="1"></td>
            <td><input class="form-control unit-input" type="text" readonly value=""></td>
            <td><input class="form-control line-input" type="text" readonly value=""></td>
            <td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm remove-row">Remove</button></td>
        `;
        table.appendChild(tr);
        recalc();
    });

    recalc();
});
</script>
