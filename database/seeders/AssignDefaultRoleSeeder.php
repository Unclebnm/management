<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AssignDefaultRoleSeeder extends Seeder
{
    public function run()
    {
        // Ensure default role exists
        $defaultRole = Role::firstOrCreate(['name' => 'Staff']);

        // Assign default role to users without a role
        User::whereNull('role_id')->update([
            'role_id' => $defaultRole->id
        ]);
    }
}

