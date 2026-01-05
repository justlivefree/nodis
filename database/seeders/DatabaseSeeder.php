<?php

namespace Database\Seeders;

use App\Models\Creator;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Random\RandomException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Creator::factory()->count(100)->create();
        User::factory()->count(10)->create();
        $users = User::all();
        foreach ($users as $user) {
            $creatorsId = Creator::inRandomOrder()
                ->limit(fake()->numberBetween(1, 5))
                ->get()
                ->map(fn(Creator $creator) => $creator->id);
            $user->creators()->attach($creatorsId);
        }
    }
}
