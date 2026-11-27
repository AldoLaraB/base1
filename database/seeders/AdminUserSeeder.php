<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Amministratore',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password123')),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->assignRole('admin');

        $this->command->info('Admin creato: admin@example.com');
    }
}
