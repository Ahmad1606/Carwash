<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'service' => [
                'id' => $this->service_id,
                'name' => optional($this->service)->name,
            ],
            'qty' => $this->qty,
            'unit_price' => (string) $this->unit_price,
            'line_total' => (string) $this->line_total,
        ];
    }
}
