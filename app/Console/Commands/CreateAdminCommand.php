<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin {--name=} {--email=}';

    protected $description = 'Create an administrator account from the trusted server console';

    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?? $this->ask('Nama admin')));
        $email = mb_strtolower(trim((string) ($this->option('email') ?? $this->ask('Email admin'))));
        $password = $this->secret('Password admin (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Konfirmasi password admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->info("Akun admin {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}
