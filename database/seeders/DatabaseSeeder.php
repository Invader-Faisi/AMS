<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Student;
use App\Models\User;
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
//         User::factory(50)->create();
//
        User::factory()->create([
            'name' => 'Faisal',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
        ]);

        User::factory(50)->create();

        Leave::factory(50)->create();

    }
}
