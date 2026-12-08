<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $plainPassword = env('SEEDER_SUPERADMIN_PASSWORD');
        $generated = false;

        if (empty($plainPassword)) {
            if (app()->isProduction()) {
                throw new \RuntimeException('SEEDER_SUPERADMIN_PASSWORD wajib diset di .env pada environment production.');
            }
            $plainPassword = Str::password(16);
            $generated = true;
        }

        $user = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nik'           => '000000',
                'name'          => 'Administrator',
                'email'         => 'admin@simrs.com',
                'password'      => Hash::make($plainPassword),
                'unit_kerja_id' => null,
            ]
        );

        $user->forceFill([
            'role'      => 'superadmin',
            'is_active' => true,
        ])->save();

        if ($generated && $this->command) {
            $this->command->warn("SuperAdminSeeder generated temporary password for 'admin': {$plainPassword}");
        }
    }
}