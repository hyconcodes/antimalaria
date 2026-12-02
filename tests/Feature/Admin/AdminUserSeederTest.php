<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

test('database seeding creates a verified administrator and prints a temporary password', function () {
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => null,
    ]);

    Artisan::call('db:seed');

    $output = Artisan::output();
    $admin = User::query()->where('email', 'admin@antimalaria.com')->firstOrFail();
    preg_match('/TEMPORARY_ADMIN_PASSWORD=([^\r\n]+)/', $output, $matches);

    expect($admin->name)->toBe('Antimalaria Administrator')
        ->and($admin->email_verified_at)->not->toBeNull()
        ->and($matches)->toHaveCount(2)
        ->and(strlen($matches[1]))->toBe(48)
        ->and(ctype_xdigit($matches[1]))->toBeTrue()
        ->and(Hash::check($matches[1], $admin->password))->toBeTrue();

    $this->assertDatabaseCount('users', 1);

    $this->actingAs($admin)
        ->get(route('admin.rules.index'))
        ->assertOk();
});

test('database seeding does not reset or reveal an existing administrator password', function () {
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => null,
    ]);
    $existingPassword = 'Existing-Admin-Password-123!';
    $admin = User::factory()->create([
        'email' => 'admin@antimalaria.com',
        'password' => Hash::make($existingPassword),
    ]);

    Artisan::call('db:seed');

    expect(Hash::check($existingPassword, $admin->fresh()->password))->toBeTrue()
        ->and(Artisan::output())->toContain('already exists')
        ->not->toContain('TEMPORARY_ADMIN_PASSWORD=');

    $this->assertDatabaseCount('users', 1);
});

test('database seeding uses the configured password without printing it', function () {
    $configuredPassword = 'Permanent-Admin-Password-123!';
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => $configuredPassword,
    ]);

    Artisan::call('db:seed');

    $admin = User::query()->where('email', 'admin@antimalaria.com')->firstOrFail();

    expect(Hash::check($configuredPassword, $admin->password))->toBeTrue()
        ->and(Artisan::output())->toContain('using ANTIMALARIA_ADMIN_PASSWORD')
        ->not->toContain($configuredPassword)
        ->not->toContain('TEMPORARY_ADMIN_PASSWORD=');

    $this->assertDatabaseCount('users', 1);
});

test('database seeding updates an existing administrator from the configured password', function () {
    $configuredPassword = 'Permanent-Admin-Password-456!';
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => $configuredPassword,
    ]);
    $admin = User::factory()->create([
        'email' => 'admin@antimalaria.com',
        'password' => Hash::make('Previous-Admin-Password-123!'),
    ]);

    Artisan::call('db:seed');

    expect(Hash::check($configuredPassword, $admin->fresh()->password))->toBeTrue()
        ->and(Artisan::output())->toContain('updated from ANTIMALARIA_ADMIN_PASSWORD')
        ->not->toContain($configuredPassword)
        ->not->toContain('TEMPORARY_ADMIN_PASSWORD=');

    $this->assertDatabaseCount('users', 1);
});

test('administrator seeding is refused when the address is not allow-listed', function () {
    config(['resistance-assessment.admin_emails' => []]);

    expect(fn () => app(AdminUserSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'Add admin@antimalaria.com to ANTIMALARIA_ADMIN_EMAILS');

    $this->assertDatabaseCount('users', 0);
});

test('administrator seeding rejects a configured password shorter than twelve characters', function () {
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => 'too-short',
    ]);

    expect(fn () => app(AdminUserSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'ANTIMALARIA_ADMIN_PASSWORD must be at least 12 characters.');

    $this->assertDatabaseCount('users', 0);
});
