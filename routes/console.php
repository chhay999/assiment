<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:role {email} {role : admin, property_owner or user}', function (string $email, string $role): int {
    $user = User::query()->where('email', $email)->first();
    $newRole = UserRole::tryFrom($role);

    if ($user === null || $newRole === null) {
        $this->error($user === null ? "No user has the email {$email}." : "Unknown role: {$role}.");

        return 1;
    }

    $user->role = $newRole;
    $user->save();
    $this->info("{$user->name} is now: {$newRole->label()}.");

    return 0;
})->purpose('Set the role of an existing user, for example to create the first admin');
