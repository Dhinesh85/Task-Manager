<?php

namespace Database\Seeders;

use App\Models\TaskStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TaskStatus::create(['name' => 'Open']);
        TaskStatus::create(['name' => 'In Progress']);
        TaskStatus::create(['name' => 'Waiting for Verification']);
        TaskStatus::create(['name' => 'Completed']);
        TaskStatus::create(['name' => 'Not Approved']);
    }
}
