<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'First Task',
            'description' => 'This is the first task description.',
            'status' => 'pending',
            'user_id' => 1,
        ]);

        Task::create([
            'title' => 'Second Task',
            'description' => 'This is the second task description.',
            'status' => 'pending',
            'user_id' => 1,
        ]);

        Task::create([
            'title' => 'Third Task',
            'description' => 'This is the third task description.',
            'status' => 'done',
            'user_id' => 1,
        ]);
    }
}
