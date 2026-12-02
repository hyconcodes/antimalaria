<?php

use App\Models\AssessmentRule;
use App\Models\User;

test('seed route is unavailable when no token is configured', function () {
    config(['resistance-assessment.seed_token' => null]);

    $this->get('/seed?token=anything')->assertNotFound();
});

test('seed route is unavailable when the token does not match', function () {
    config(['resistance-assessment.seed_token' => 'expected-token']);

    $this->get('/seed?token=wrong-token')->assertNotFound();
});

test('seed route runs database seeding when the token matches', function () {
    config([
        'resistance-assessment.seed_token' => 'expected-token',
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => null,
    ]);

    $response = $this->get('/seed?token=expected-token');

    $response->assertOk();

    expect(User::query()->where('email', 'admin@antimalaria.com')->exists())->toBeTrue()
        ->and(AssessmentRule::query()->count())->toBe(4)
        ->and(User::query()->count())->toBe(1);
});

test('seed route reports seeder failures as plain text', function () {
    config([
        'resistance-assessment.seed_token' => 'expected-token',
        'resistance-assessment.admin_emails' => [],
    ]);

    $this->get('/seed?token=expected-token')
        ->assertStatus(500)
        ->assertSee('ANTIMALARIA_ADMIN_EMAILS', false);
});
