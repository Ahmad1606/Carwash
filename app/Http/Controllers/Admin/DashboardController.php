<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'pendingCount' => Order::where('status', 'pending')->count(),
            'inProgressCount' => Order::where('status', 'in_progress')->count(),
            'completedCount' => Order::where('status', 'completed')->count(),
        ]);
    }
}
