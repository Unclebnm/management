<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'make:admin';
    protected $description = 'Create an Admin user for the system';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle() // removed ": void" for PHP < 8.1
    {
        $name = $this->ask('Enter admin name');
        $email = $this->ask('Enter admin email');
        $password = $this->secret('Enter password');

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error('A user with this email already exists.');
            return 1;
        }

        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => 1, // assuming "Admin" role id is 1
            'is_active' => true,
        ]);

        $this->info('Admin user created successfully!');
        return 0;
    }
}
