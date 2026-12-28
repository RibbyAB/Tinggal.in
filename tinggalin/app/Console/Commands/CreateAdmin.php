<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'tinggal:create-admin
        {email : Email login admin}
        {--name=Admin : Nama admin}
        {--phone= : Nomor telepon}';

    protected $description = 'Buat akun Admin tanpa mengubah akun yang sudah ada';

    public function handle(): int
    {
        $email = (string) $this->argument('email');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah dipakai akun lain. Akun yang sudah ada tidak diubah.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimal 10 karakter)');

        if (! is_string($password) || strlen($password) < 10) {
            $this->error('Password minimal 10 karakter.');

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $this->option('name'),
            'email' => $email,
            'phone' => $this->option('phone'),
            'password' => Hash::make($password),
            'role' => 'ADMIN',
            'is_active' => true,
        ]);

        $this->info("Akun Admin siap: {$user->email}");

        return self::SUCCESS;
    }
}
