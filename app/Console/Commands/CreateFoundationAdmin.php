<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateFoundationAdmin extends Command
{
    protected $signature = 'foundation:admin';
    protected $description = 'Create a Renel Foundation administrator using interactive prompts';

    public function handle(): int
    {
        $name = $this->ask('Administrator name');
        $email = Str::lower((string) $this->ask('Administrator email'));
        $password = $this->secret('Password (minimum 12 characters)');
        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 12) {
            $this->error('Provide a name, valid email, and password with at least 12 characters.');
            return self::FAILURE;
        }
        if (User::where('email', $email)->exists()) {
            $this->error('That email is already assigned to a user.');
            return self::FAILURE;
        }
        $user = User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'email_verified_at' => now()]);
        $role = Role::where('name', 'super-administrator')->firstOrFail();
        $user->roles()->attach($role);
        $this->info('Administrator created. Sign in at '.url('/admin/login'));
        return self::SUCCESS;
    }
}
