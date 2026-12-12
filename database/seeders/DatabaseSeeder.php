<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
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
        // Task::create([
        //     'name' => 'Task 1',
        //     'category' => 'Study',
        //     'priority' => 'high',
        // ]);

        Task::create([
            'name' => 'Task 2',
            'category' => 'Work',
            'priority' => 'high',
            'status' => 'pending'
        ]);

        Task::create([
            'name' => 'Task 3',
            'category' => 'Fun',
            'priority' => 'low',
            'status' => 'completed'
        ]);

        // User::factory()->create([
        //     'name' => 'Caio',
        //     'email' => 'caio@email.com',
        //     'password' => bcrypt('12345678')
        // ]);
    }
}
