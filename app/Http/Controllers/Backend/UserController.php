<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('backend.users.index', [
            'users' => User::query()->orderBy('name')->orderBy('id')->paginate(15),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Change a user's role.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['role' => ['required', Rule::enum(UserRole::class)]]);
        $role = UserRole::from($validated['role']);

        if ($user->is($request->user())) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        if ($role !== UserRole::PropertyOwner && $user->properties()->exists()) {
            return back()->withErrors(['role' => $user->name.' still owns a property. Assign it to another owner first.']);
        }

        $user->role = $role;
        $user->save();

        return to_route('users.index')->with('status', $user->name.' is now: '.$role->label().'.');
    }
}
