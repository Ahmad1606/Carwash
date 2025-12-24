<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $vehicleId = (int) $this->route('vehicle')->id;

        return [
            'customer_id' => ['required','exists:customers,id'],
            'plate_no' => ['required','string','max:50', Rule::unique('vehicles','plate_no')->ignore($vehicleId)],
            'vehicle_type' => ['required','string','max:100'],
            'color' => ['nullable','string','max:50'],
        ];
    }
}
