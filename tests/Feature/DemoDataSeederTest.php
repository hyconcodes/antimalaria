<?php

use App\Enums\AssessmentOutcome;
use App\Enums\RuleStatus;
use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

test('database seeding provides repeatable screenshot data with every assessment outcome', function () {
    config([
        'resistance-assessment.admin_emails' => ['admin@antimalaria.com'],
        'resistance-assessment.admin_password' => null,
    ]);

    Artisan::call('db:seed');

    $admin = User::query()->where('email', 'admin@antimalaria.com')->firstOrFail();

    expect($admin->assessments()->count())->toBe(12)
        ->and($admin->assessments()->where('result_code', AssessmentOutcome::ResistanceAssociatedPattern->value)->count())->toBe(4)
        ->and($admin->assessments()->where('result_code', AssessmentOutcome::NoQualifyingMarker->value)->count())->toBe(4)
        ->and($admin->assessments()->where('result_code', AssessmentOutcome::Indeterminate->value)->count())->toBe(4)
        ->and(AssessmentRule::query()->count())->toBe(4)
        ->and(AssessmentRule::query()->where('status', RuleStatus::Approved->value)->where('enabled', true)->count())->toBe(2);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('DEMO-SAMPLE-012');

    $this->get(route('assessments.index'))
        ->assertOk()
        ->assertSee('DEMO-SAMPLE-012');

    $matchedAssessment = Assessment::query()
        ->whereBelongsTo($admin)
        ->where('result_code', AssessmentOutcome::ResistanceAssociatedPattern->value)
        ->firstOrFail();

    $this->get(route('assessments.show', $matchedAssessment->id))
        ->assertOk()
        ->assertSee('DEMO ONLY: PfCRT codon 76 example')
        ->assertSee('Synthetic demonstration source (not evidence)');

    $this->get(route('admin.rules.index'))
        ->assertOk()
        ->assertSee('DEMO ONLY: PfCRT codon 76 example')
        ->assertSee('Audit history');

    Artisan::call('db:seed');

    $this->assertDatabaseCount('assessments', 12);
    $this->assertDatabaseCount('assessment_rules', 4);
    $this->assertDatabaseCount('assessment_rule_sources', 4);
    $this->assertDatabaseCount('assessment_rule_audits', 11);
});
