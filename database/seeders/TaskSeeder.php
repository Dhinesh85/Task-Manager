<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */ public function run()
    {
        $project = Project::first();
        $status = TaskStatus::where('name', 'Open')->first();
        $employeeRole = Role::where('name', 'employee')->first();
        $employee = User::where('role_id', $employeeRole->id)->first();
        $managerRole = Role::where('name', 'manager')->first();
        $creator = User::where('role_id', $managerRole->id)->first();


        if (!$project || !$status || !$employee || !$creator) {
            $this->command->info('Missing data: please seed Projects, Roles, Users, or TaskStatuses first.');
            return;
        }

        Task::create([
            'title' => 'Design Landing Page',
            'description' => 'Create initial mockups for the landing page.',
            'project_id' => $project->id,
            'assigned_to' => $employee->id,
            'created_by' => $creator->id,
            'manager_id' => $creator->id,
            'task_status_id' => $status->id,
            'deadline' => now()->addDays(7),
            'admin_comment' => 'Initial mockups created.',
        ]);
    }
}
