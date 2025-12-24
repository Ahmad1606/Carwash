<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;

class StaffOrderApiController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.service','customer','vehicle'])
            ->where('assigned_staff_id', auth()->id())
            ->latest()
            ->get();

        return OrderResource::collection($orders);
    }
}
