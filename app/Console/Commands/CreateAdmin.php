<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--username=} {--email=} {--password=}';

    protected $description = 'Buat akun admin untuk masuk ke panel admin';

    public function handle(): int
    {
        $username = $this->option('username') ?: $this->ask('Nama pengguna', 'Admin');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password (minimal 8 karakter)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');
            return self::FAILURE;
        }
        if (strlen((string) $password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first() ?? new User(['email' => $email]);
        $user->forceFill([
            'username' => $username,
            'password' => $password,
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ])->save();

        $this->info("Admin siap dipakai: {$email}");
        return self::SUCCESS;
    }
}
