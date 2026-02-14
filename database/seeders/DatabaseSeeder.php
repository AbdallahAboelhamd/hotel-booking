<?php

namespace Database\Seeders;

use App\Models\{User,Hotel,Room};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

      User::factory()->create([
            'name' => 'Test2 User',
            'email' => 'test2@test.com',
            'password' => bcrypt('12345678'), 
        ]);

        Hotel::factory(10)->create()->each(function ($hotel) {
            Room::factory(5)->create([
                'hotel_id' => $hotel->id 
            ]);
        });
    }
}
    

