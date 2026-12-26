<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('backend.services.index', [
            'services' => Service::latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('backend.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($request->validate([
            'icon' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]));

        return to_route('services.index')->with('status', 'Service created.');
    }

    public function show(Service $service): View
    {
        return view('backend.services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('backend.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($request->validate([
            'icon' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]));

        return to_route('services.index')->with('status', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return to_route('services.index')->with('status', 'Service deleted.');
    }
}
