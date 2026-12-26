<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceApiController extends Controller
{
    public function index()
    {
        $services = Service::get();
        return ServiceResource::collection($services);
    }

    public function show(Service $service)
    {
        return new ServiceResource($service);
    }
}
