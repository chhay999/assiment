<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        return view('backend.properties.index', [
            'properties' => Property::query()
                ->manageableBy($request->user())
                ->with('owner')
                ->withCount('rooms')
                ->orderBy('name')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        return view('backend.properties.create', ['owners' => $this->selectableOwners($request)]);
    }

    public function store(Request $request): RedirectResponse
    {
        Property::create($this->validated($request));

        return to_route('properties.index')->with('status', 'Property created.');
    }

    public function edit(Request $request, Property $property): View
    {
        $this->authorize('manage', $property);

        return view('backend.properties.edit', [
            'property' => $property,
            'owners' => $this->selectableOwners($request),
        ]);
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorize('manage', $property);

        $property->update($this->validated($request));

        return to_route('properties.index')->with('status', 'Property updated.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $this->authorize('manage', $property);

        if ($property->rooms()->exists()) {
            return back()->withErrors([
                'property' => 'This property cannot be deleted while it still has rooms.',
            ]);
        }

        $property->delete();

        return to_route('properties.index')->with('status', 'Property deleted.');
    }

    /**
     * Admins choose the owner; property owners always own what they create.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];

        if ($request->user()->isAdmin()) {
            $rules['owner_id'] = [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::PropertyOwner->value),
            ];

            return $request->validate($rules);
        }

        return [...$request->validate($rules), 'owner_id' => $request->user()->id];
    }

    /**
     * @return Collection<int, User>
     */
    private function selectableOwners(Request $request): Collection
    {
        return $request->user()->isAdmin()
            ? User::query()->where('role', UserRole::PropertyOwner)->orderBy('name')->get()
            : new Collection;
    }
}
