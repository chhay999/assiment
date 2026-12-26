<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Optional accounts and rooms for trying the site locally. It creates no
 * bookings and never runs unless it is called by name.
 */
class DemoHotelSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('The demo accounts use a public password and must not exist in production.');
        }

        $this->account('Demo Admin', 'admin@example.com', UserRole::Admin);
        $this->account('Demo Customer', 'customer@example.com', UserRole::User);
        $owner = $this->account('Demo Owner', 'owner@example.com', UserRole::PropertyOwner);

        $property = Property::query()->firstOrCreate(
            ['name' => 'Riverside Hotel', 'owner_id' => $owner->id],
            ['address' => 'Sisowath Quay, Phnom Penh', 'description' => 'A quiet hotel next to the river.'],
        );

        $roomTypes = [
            ['name' => 'Junior Suite', 'price' => 45.50, 'star' => 3, 'capacity' => 2, 'image' => 'room-1.jpg'],
            ['name' => 'Executive Suite', 'price' => 80, 'star' => 4, 'capacity' => 3, 'image' => 'room-2.jpg'],
            ['name' => 'Super Deluxe', 'price' => 120, 'star' => 5, 'capacity' => 4, 'image' => 'room-3.jpg'],
        ];

        foreach ($roomTypes as $index => $details) {
            $thumbnail = 'room-types/demo-'.$details['image'];
            Storage::disk('public')->put($thumbnail, file_get_contents(public_path('theme/img/'.$details['image'])));

            $roomType = RoomType::query()->firstOrCreate(['name' => $details['name']], [
                'thumbnail' => $thumbnail,
                'price' => $details['price'],
                'star' => $details['star'],
                'accessories' => ['Wifi' => 'Yes', 'Breakfast' => 'Included'],
                'description' => 'A comfortable room with a private bathroom.',
            ]);

            Room::query()->firstOrCreate(
                ['title' => 'Room '.(101 + $index), 'property_id' => $property->id],
                ['room_type_id' => $roomType->id, 'floor' => 'First Floor', 'capacity' => $details['capacity']],
            );
        }
    }

    private function account(string $name, string $email, UserRole $role): User
    {
        return User::query()->where('email', $email)->first()
            ?? tap(new User(['name' => $name, 'email' => $email, 'phone' => '+855 12 345 678', 'password' => 'password']), function (User $user) use ($role): void {
                $user->role = $role;
                $user->save();
            });
    }
}
