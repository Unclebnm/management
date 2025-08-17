<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run()
    {
        // Create department
        $department = Department::firstOrCreate(['name' => 'IT Department']);

        // Create role
        $role = Role::firstOrCreate(['name' => 'Manager']);

        // Create manager user
        User::firstOrCreate([
            'email' => 'manager@gmail.com'
        ], [
            'name' => 'king kaka',
            'password' => Hash::make('12345678'),
            'role_id' => $role->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }
}


