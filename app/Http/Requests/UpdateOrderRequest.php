<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => ['required','exists:customers,id'],
            'vehicle_id' => ['required','exists:vehicles,id'],
            'assigned_staff_id' => ['nullable','exists:users,id'],
            'scheduled_at' => ['nullable','date'],
            'status' => ['required','in:pending,in_progress,completed,cancelled'],

            'items' => ['required','array','min:1'],
            'items.*.service_id' => ['required','exists:services,id'],
            'items.*.qty' => ['required','integer','min:1'],
        ];
    }
}
