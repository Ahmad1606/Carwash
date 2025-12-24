<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'scheduled_at' => optional($this->scheduled_at)->toISOString(),
            'staff_note' => $this->staff_note,
            'total_amount' => (string) $this->total_amount,

            'customer' => [
                'id' => $this->customer_id,
                'full_name' => optional($this->customer)->full_name,
                'phone' => optional($this->customer)->phone,
            ],
            'vehicle' => [
                'id' => $this->vehicle_id,
                'plate_no' => optional($this->vehicle)->plate_no,
                'vehicle_type' => optional($this->vehicle)->vehicle_type,
                'color' => optional($this->vehicle)->color,
            ],
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
