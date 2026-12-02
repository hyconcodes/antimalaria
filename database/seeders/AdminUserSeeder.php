<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    private const ADMIN_EMAIL = 'admin@antimalaria.com';

    public function run(): void
    {
        if (! in_array(self::ADMIN_EMAIL, config('resistance-assessment.admin_emails', []), true)) {
            throw new RuntimeException('Add admin@antimalaria.com to ANTIMALARIA_ADMIN_EMAILS before seeding the administrator.');
        }

        $configuredPassword = config('resistance-assessment.admin_password');

        if ($configuredPassword !== null && $configuredPassword !== '') {
            if (! is_string($configuredPassword) || mb_strlen($configuredPassword) < 12) {
                throw new RuntimeException('ANTIMALARIA_ADMIN_PASSWORD must be at least 12 characters.');
            }
        } else {
            $configuredPassword = null;
        }

        $output = $this->command->getOutput();

        $admin = User::query()->where('email', self::ADMIN_EMAIL)->first();

        if ($admin !== null) {
            if ($configuredPassword !== null && ! Hash::check($configuredPassword, $admin->password)) {
                $admin->password = Hash::make($configuredPassword);
                $admin->save();

                $output->writeln('Admin password updated from ANTIMALARIA_ADMIN_PASSWORD.');
            } else {
                $output->writeln('Admin account already exists; its password and verification status were not changed.');
            }

            return;
        }

        $password = $configuredPassword ?? bin2hex(random_bytes(24));

        $admin = new User;
        $admin->name = 'Antimalaria Administrator';
        $admin->email = self::ADMIN_EMAIL;
        $admin->email_verified_at = Carbon::now();
        $admin->password = Hash::make($password);
        $admin->save();

        if ($configuredPassword !== null) {
            $output->writeln('Admin account created using ANTIMALARIA_ADMIN_PASSWORD; the password was not printed.');

            return;
        }

        $output->writeln('TEMPORARY_ADMIN_PASSWORD='.$password);
    }
}
