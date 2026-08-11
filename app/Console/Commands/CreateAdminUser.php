<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create 
                            {--name= : Nama admin}
                            {--email= : Email admin}
                            {--password= : Password admin}
                            {--phone= : Nomor telepon admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat akun admin baru';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Membuat Akun Admin Baru ===');
        $this->newLine();

        // Ambil input dari option atau prompt interaktif
        $name = $this->option('name') ?: $this->ask('Nama Admin');
        $email = $this->option('email') ?: $this->ask('Email Admin');
        $password = $this->option('password') ?: $this->secret('Password Admin');
        $phone = $this->option('phone') ?: $this->ask('Nomor Telepon Admin (opsional)', null);

        // Validasi
        if (empty($name) || empty($email) || empty($password)) {
            $this->error('Nama, email, dan password wajib diisi!');
            return Command::FAILURE;
        }

        // Cek apakah email sudah ada
        if (User::where('email', $email)->exists()) {
            $this->error("Email {$email} sudah terdaftar!");
            return Command::FAILURE;
        }

        // Buat admin user
        try {
            $admin = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
                'phone_number' => $phone,
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]);

            $this->newLine();
            $this->info('✓ Akun admin berhasil dibuat!');
            $this->table(
                ['Field', 'Value'],
                [
                    ['ID', $admin->id],
                    ['Nama', $admin->name],
                    ['Email', $admin->email],
                    ['Role', $admin->role],
                    ['Phone', $admin->phone_number ?? '-'],
                ]
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Gagal membuat akun admin: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
