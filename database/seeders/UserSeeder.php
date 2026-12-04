<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment(['local', 'testing'])) {
            User::updateOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Viewer Admin',
                    'password' => bcrypt('admin'),
                    'role' => 'viewer',
                ]
            );
        } else {
            $legacyAdmin = User::where('email', 'admin@gmail.com')->first();
            if ($legacyAdmin) {
                $legacyAdmin->forceFill(['role' => 'viewer'])->save();
            }
        }

        foreach (['abdul.muhshi@bps.go.id', 'muammal.adib@bps.go.id'] as $superAdminEmail) {
            $user = User::where('email', $superAdminEmail)->first();
            if ($user) {
                $user->forceFill(['role' => 'super_admin'])->save();
            }
        }
    }
}
