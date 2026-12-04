<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ConfigureViewerAndSuperAdmins extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:configure-viewer-and-super-admins';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Konfigurasi role viewer untuk admin@gmail.com dan super_admin untuk admin pegawai';

    /**
     * Daftar email pegawai yang dipromosikan menjadi super_admin.
     *
     * @var array<int, string>
     */
    private const SUPER_ADMIN_EMAILS = [
        'abdul.muhshi@bps.go.id',
        'muammal.adib@bps.go.id',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        foreach (self::SUPER_ADMIN_EMAILS as $email) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $this->warn("User {$email} tidak ditemukan, dilewati.");

                continue;
            }

            $user->forceFill(['role' => 'super_admin'])->save();
            $this->info("User {$email} ditetapkan memiliki role super_admin.");
        }

        $legacyAdmin = User::where('email', 'admin@gmail.com')->first();

        if ($legacyAdmin) {
            $legacyAdmin->forceFill(['role' => 'viewer'])->save();
            $this->info('User admin@gmail.com diturunkan menjadi role viewer (read-only).');
        } else {
            $this->line('User admin@gmail.com tidak ditemukan.');
        }

        return self::SUCCESS;
    }
}
