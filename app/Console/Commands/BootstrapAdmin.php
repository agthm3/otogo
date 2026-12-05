<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class BootstrapAdmin extends Command
{
    protected $signature = 'otogo:bootstrap-admin {email : Email akun yang sudah terdaftar}';

    protected $description = 'Memberikan role admin dan permission Spatie ke akun yang sudah ada.';

    public function handle(): int
    {
        Artisan::call('db:seed', ['--class' => RolePermissionSeeder::class, '--force' => true]);

        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Akun dengan email {$email} tidak ditemukan.");
            return self::FAILURE;
        }

        $user->assignRole('admin');
        $this->info("Akun {$user->name} ({$user->email}) sekarang memiliki role admin.");

        return self::SUCCESS;
    }
}
