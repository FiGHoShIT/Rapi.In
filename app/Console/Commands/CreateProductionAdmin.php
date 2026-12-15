<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateProductionAdmin extends Command
{
    /**
     * @var string
     */
    protected $signature = 'rapiin:create-admin
                            {--name= : Nama lengkap Admin}
                            {--email= : Email resmi Admin}
                            {--phone= : Nomor HP/WhatsApp Admin (opsional)}
                            {--password= : Kata sandi kuat (minimal 12 karakter, huruf besar/kecil, angka, simbol)}';

    /**
     * @var string
     */
    protected $description = 'Buat atau perbarui akun Admin produksi Rapi.in dengan kebijakan kata sandi kuat (SEC-14)';

    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?: $this->ask('Nama lengkap Admin', 'Admin Rapi.in')));
        $email = strtolower(trim((string) ($this->option('email') ?: $this->ask('Email resmi Admin'))));
        $phone = trim((string) ($this->option('phone') ?? ''));
        $password = (string) ($this->option('password') ?: $this->secret('Kata sandi kuat (min. 12 karakter, huruf besar, kecil, angka, simbol)'));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama dan format email Admin harus valid.');

            return self::FAILURE;
        }

        $weakBlocked = ['password', 'password123!', 'admin123', '123456789012'];
        if (
            strlen($password) < 12
            || in_array(strtolower($password), $weakBlocked, true)
            || ! preg_match('/[A-Z]/', $password)
            || ! preg_match('/[a-z]/', $password)
            || ! preg_match('/[0-9]/', $password)
            || ! preg_match('/[^A-Za-z0-9]/', $password)
        ) {
            $this->error('Kata sandi terlalu lemah. Minimal 12 karakter dan wajib mengandung huruf besar, huruf kecil, angka, serta simbol.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'phone' => $phone !== '' ? $phone : null,
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
            ]
        );

        // Revoke any old sessions whenever admin password is rotated
        $user->tokens()->delete();

        $this->info("Akun Admin produksi berhasil disimpan untuk {$user->email} (ID: {$user->id}).");

        return self::SUCCESS;
    }
}
