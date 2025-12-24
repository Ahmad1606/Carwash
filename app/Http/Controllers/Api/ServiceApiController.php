<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;

class ServiceApiController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return ServiceResource::collection($services);
    }
}
