<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => ['required','in:pending,in_progress,completed'],
            'staff_note' => ['nullable','string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $status = $this->input('status');
            $note = trim((string)$this->input('staff_note'));

            if ($status === 'completed' && $note === '') {
                $validator->errors()->add('staff_note', 'Completion note required when completing an order.');
            }
        });
    }
}
