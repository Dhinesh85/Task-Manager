<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $admin = Role::where('name','admin')->first();
        $manager = Role::where('name','manager')->first();
        $employee = Role::where('name','employee')->first();

        User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>Hash::make('password'),'role_id'=>$admin->id]);
        User::create(['name'=>'Manager','email'=>'manager@example.com','password'=>Hash::make('password'),'role_id'=>$manager->id]);
        User::create(['name'=>'Employee One','email'=>'emp1@example.com','password'=>Hash::make('password'),'role_id'=>$employee->id]);
        User::create(['name'=>'Employee Two','email'=>'emp2@example.com','password'=>Hash::make('password'),'role_id'=>$employee->id]);
    }
}
