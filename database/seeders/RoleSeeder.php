<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        Role::create(['name' => 'admin', 'can_create' => true, 'can_view' => true, 'can_update' => true, 'can_delete' => true]);
        Role::create(['name' => 'manager', 'can_create' => true, 'can_view' => true, 'can_update' => true, 'can_delete' => false]);
        Role::create(['name' => 'employee', 'can_create' => false, 'can_view' => true, 'can_update' => true, 'can_delete' => false]);
    }
}
