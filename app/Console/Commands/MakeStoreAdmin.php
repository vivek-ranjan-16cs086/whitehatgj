<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeStoreAdmin extends Command
{
    protected $signature = 'gopinath:make-admin';
    protected $description = 'Create or promote a Gopinath staff account';

    public function handle(): int
    {
        $phone = $this->ask('Staff mobile number');
        $user = User::where('phone', $phone)->first();
        $name = $user?->name ?? $this->ask('Staff name');
        $email = $user?->email ?? $this->ask('Email address (optional)');
        $password = $this->secret('Set a password (minimum 8 characters)');
        if (strlen((string) $password) < 8) {
            $this->error('Password must have at least 8 characters.');
            return self::FAILURE;
        }
        $user ??= new User();
        $user->fill(['name' => $name, 'phone' => $phone, 'email' => $email ?: null, 'role' => 'admin', 'is_active' => true, 'password' => Hash::make($password)]);
        $user->save();
        $this->info('Admin account is ready. Sign in at /admin/login.');
        return self::SUCCESS;
    }
}
