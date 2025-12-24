<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => ['required','exists:customers,id'],
            'plate_no' => ['required','string','max:50','unique:vehicles,plate_no'],
            'vehicle_type' => ['required','string','max:100'],
            'color' => ['nullable','string','max:50'],
        ];
    }
}
