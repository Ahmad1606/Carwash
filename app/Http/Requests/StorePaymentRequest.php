<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'method' => ['required','in:cash,ewallet'],
            'paid_amount' => ['required','numeric','min:0'],
            'paid_at' => ['required','date'],
            'reference_no' => ['nullable','string','max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $order = $this->route('order');

            if (!$order) {
                return;
            }

            if ($order->status !== 'completed') {
                $validator->errors()->add('order', 'Payment allowed only when order is completed.');
                return;
            }

            if ($order->payment) {
                $validator->errors()->add('order', 'Payment already exists for this order.');
                return;
            }

            $paid = number_format((float)$this->input('paid_amount'), 2, '.', '');
            $total = number_format((float)$order->total_amount, 2, '.', '');

            if ($paid !== $total) {
                $validator->errors()->add('paid_amount', 'Payment amount must equal order total amount.');
            }
        });
    }
}
