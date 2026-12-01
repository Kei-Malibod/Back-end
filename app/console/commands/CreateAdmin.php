<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {email : Email for the administrator}';
    protected $description = 'Create or promote an administrator with a password entered privately';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->secret('Admin password (at least 8 characters)');
        $validation = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(8)],
        ]);
        if ($validation->fails()) {
            $this->error($validation->errors()->first());
            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) $user->name = $this->ask('Display name', 'Administrator');
        $user->role = 'admin';
        $user->password = Hash::make($password);
        $user->save();
        $this->info('Administrator account is ready.');
        return self::SUCCESS;
    }
}
