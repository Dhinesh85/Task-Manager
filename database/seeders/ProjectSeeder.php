<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        $creator = User::first();
        Project::create(['title' => 'Website Revamp', 'description' => 'Revamp the website', 'created_by' => $creator->id]);
        Project::create(['title' => 'Mobile App', 'description' => 'Mobile application', 'created_by' => $creator->id]);
    }
}
