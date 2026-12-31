<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateOwner extends Command
{
    protected $signature = 'tinggal:create-owner
        {email? : Email login owner (default: OWNER_EMAIL)}
        {--name=Owner : Nama owner}
        {--phone= : Nomor telepon}
        {--password= : Password (kosongkan agar diminta secara interaktif)}
        {--if-missing : Jangan reset akun Owner yang sudah ada}
        {--password-only : Ganti password akun Owner yang sudah ada saja}';

    protected $description = 'Buat atau reset akun Owner pertama untuk deployment produksi (tanpa data demo)';

    public function handle(): int
    {
        $email = (string) ($this->argument('email') ?: config('app.owner_email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid. Berikan email sebagai argumen atau atur OWNER_EMAIL.');

            return self::FAILURE;
        }

        $existingOwner = User::where('email', $email)->where('role', 'OWNER')->first();

        if ($this->option('password-only') && ! $existingOwner) {
            $this->error("Akun Owner tidak ditemukan: {$email}");

            return self::FAILURE;
        }

        if ($this->option('if-missing') && $existingOwner) {
            $this->info("Akun Owner sudah ada: {$email}");

            return self::SUCCESS;
        }

        $password = $this->option('password') ?: $this->secret('Password (minimal 10 karakter)');

        if (! is_string($password) || strlen($password) < 10) {
            $this->error('Password minimal 10 karakter.');

            return self::FAILURE;
        }

        if ($this->option('password-only')) {
            $existingOwner->update([
                'password' => Hash::make($password),
            ]);

            $this->info("Password akun Owner diperbarui: {$email}");

            return self::SUCCESS;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name'),
                'phone' => $this->option('phone'),
                'password' => Hash::make($password),
                'role' => 'OWNER',
                'is_active' => true,
            ],
        );

        $this->info("Akun Owner siap: {$user->email}");

        return self::SUCCESS;
    }
}
