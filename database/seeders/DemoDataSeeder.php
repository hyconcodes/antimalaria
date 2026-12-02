<?php

namespace Database\Seeders;

use App\Actions\ResistanceAssessment\CreateAssessment;
use App\Enums\RuleStatus;
use App\Models\AssessmentRule;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(CreateAssessment $createAssessment): void
    {
        $admin = User::query()->where('email', 'admin@antimalaria.com')->firstOrFail();

        $rules = [
            [
                'stable_key' => 'demo-pfcrt-k76-t',
                'marker_key' => 'pfcrt_k76',
                'expected_value' => 'T',
                'name' => 'DEMO ONLY: PfCRT codon 76 example',
                'description' => 'Synthetic rule used only to populate local screenshot pages.',
                'scientific_rationale' => 'Synthetic software demonstration data. This entry has no scientific rationale and makes no scientific claim.',
                'interpretation' => 'Demonstration-only example of a matched rule. This is not evidence of resistance and must not inform clinical decisions.',
                'status' => RuleStatus::Approved,
                'enabled' => true,
                'source' => [
                    'title' => 'Synthetic demonstration source (not evidence)',
                    'url' => 'https://example.org/antimalaria/demo-pfcrt-k76-t',
                    'evidence_notes' => 'Reserved example.org URL. This synthetic fixture is not a scientific evidence source.',
                ],
            ],
            [
                'stable_key' => 'demo-pfmdr1-n86-y',
                'marker_key' => 'pfmdr1_n86',
                'expected_value' => 'Y',
                'name' => 'DEMO ONLY: PfMDR1 codon 86 example',
                'description' => 'Synthetic rule used only to populate local screenshot pages.',
                'scientific_rationale' => 'Synthetic software demonstration data. This entry has no scientific rationale and makes no scientific claim.',
                'interpretation' => 'Demonstration-only example of a matched rule. This is not evidence of resistance and must not inform clinical decisions.',
                'status' => RuleStatus::Approved,
                'enabled' => true,
                'source' => [
                    'title' => 'Synthetic demonstration source (not evidence)',
                    'url' => 'https://example.org/antimalaria/demo-pfmdr1-n86-y',
                    'evidence_notes' => 'Reserved example.org URL. This synthetic fixture is not a scientific evidence source.',
                ],
            ],
            [
                'stable_key' => 'demo-pfcrt-haplotype-pending',
                'marker_key' => 'pfcrt_haplotype_72_76',
                'expected_value' => 'CVIET',
                'name' => 'DEMO ONLY: pending haplotype example',
                'description' => 'Synthetic pending rule used only to demonstrate the review state.',
                'scientific_rationale' => 'Synthetic software demonstration data. This entry has no scientific rationale and makes no scientific claim.',
                'interpretation' => 'Demonstration-only pending rule. It is not evaluated and must not inform clinical decisions.',
                'status' => RuleStatus::PendingReview,
                'enabled' => false,
                'source' => [
                    'title' => 'Synthetic demonstration source (not evidence)',
                    'url' => 'https://example.org/antimalaria/demo-pfcrt-haplotype-pending',
                    'evidence_notes' => 'Reserved example.org URL. This synthetic fixture is not a scientific evidence source.',
                ],
            ],
            [
                'stable_key' => 'demo-pfcrt-haplotype-draft',
                'marker_key' => 'pfcrt_haplotype_72_76',
                'expected_value' => 'SVMNT',
                'name' => 'DEMO ONLY: draft haplotype example',
                'description' => 'Synthetic draft rule used only to demonstrate the draft state.',
                'scientific_rationale' => 'Synthetic software demonstration data. This entry has no scientific rationale and makes no scientific claim.',
                'interpretation' => 'Demonstration-only draft rule. It is not evaluated and must not inform clinical decisions.',
                'status' => RuleStatus::Draft,
                'enabled' => false,
                'source' => [
                    'title' => 'Synthetic demonstration source (not evidence)',
                    'url' => 'https://example.org/antimalaria/demo-pfcrt-haplotype-draft',
                    'evidence_notes' => 'Reserved example.org URL. This synthetic fixture is not a scientific evidence source.',
                ],
            ],
        ];

        foreach ($rules as $ruleData) {
            $this->seedRule($admin, $ruleData);
        }

        $scenarios = [
            [
                'pfcrt_k76' => 'T',
                'pfcrt_haplotype_72_76' => 'CVIET',
                'pfmdr1_n86' => 'Y',
            ],
            [
                'pfcrt_k76' => 'K',
                'pfcrt_haplotype_72_76' => 'SVMNT',
                'pfmdr1_n86' => 'N',
            ],
            [
                'pfcrt_k76' => 'unknown',
                'pfcrt_haplotype_72_76' => 'unknown',
                'pfmdr1_n86' => 'N',
            ],
        ];

        foreach (range(1, 12) as $index) {
            $daysAgo = 12 - $index;
            $assessedAt = now()->subDays($daysAgo)->setTime(8 + ($index % 9), 15);

            $assessment = $createAssessment->handle(
                $admin,
                [
                    'sample_reference' => sprintf('DEMO-SAMPLE-%03d', $index),
                    'collection_date' => $assessedAt->toDateString(),
                    'notes' => 'Synthetic screenshot fixture; contains no patient data.',
                    'marker_calls' => $scenarios[($index - 1) % count($scenarios)],
                ],
                sprintf('00000000-0000-4000-8000-%012d', $index),
            );

            $assessment->update(['assessed_at' => $assessedAt]);
        }
    }

    /**
     * @param array{
     *     stable_key: string,
     *     marker_key: string,
     *     expected_value: string,
     *     name: string,
     *     description: string,
     *     scientific_rationale: string,
     *     interpretation: string,
     *     status: RuleStatus,
     *     enabled: bool,
     *     source: array{title: string, url: string, evidence_notes: string}
     * } $ruleData
     */
    private function seedRule(User $admin, array $ruleData): void
    {
        $reviewedAt = $ruleData['status'] === RuleStatus::Approved ? now()->subDays(2) : null;

        $rule = AssessmentRule::query()->updateOrCreate(
            ['stable_key' => $ruleData['stable_key'], 'revision' => 1],
            [
                'marker_key' => $ruleData['marker_key'],
                'expected_value' => $ruleData['expected_value'],
                'name' => $ruleData['name'],
                'description' => $ruleData['description'],
                'scientific_rationale' => $ruleData['scientific_rationale'],
                'interpretation' => $ruleData['interpretation'],
                'evidence_classification' => 'candidate',
                'status' => $ruleData['status'],
                'enabled' => $ruleData['enabled'],
                'created_by' => $admin->id,
                'reviewed_by' => $reviewedAt === null ? null : $admin->id,
                'reviewed_at' => $reviewedAt,
            ],
        );

        $source = $rule->sources()->updateOrCreate(
            ['url' => $ruleData['source']['url']],
            [
                ...$ruleData['source'],
                'doi' => null,
                'published_on' => null,
                'reviewed_on' => null,
            ],
        );

        $draftSnapshot = $this->ruleSnapshot($ruleData, $source->toArray(), RuleStatus::Draft, false, null, null);
        $pendingSnapshot = $this->ruleSnapshot($ruleData, $source->toArray(), RuleStatus::PendingReview, false, null, null);
        $approvedSnapshot = $this->ruleSnapshot($ruleData, $source->toArray(), RuleStatus::Approved, false, $reviewedAt, $reviewedAt === null ? null : $admin->id);
        $enabledSnapshot = $this->ruleSnapshot($ruleData, $source->toArray(), RuleStatus::Approved, true, $reviewedAt, $reviewedAt === null ? null : $admin->id);

        $audits = [
            'draft_created' => [null, $draftSnapshot],
        ];

        if ($ruleData['status'] !== RuleStatus::Draft) {
            $audits['submitted_for_review'] = [$draftSnapshot, $pendingSnapshot];
        }

        if ($ruleData['status'] === RuleStatus::Approved) {
            $audits['approved'] = [$pendingSnapshot, $approvedSnapshot];
        }

        if ($ruleData['enabled']) {
            $audits['enabled'] = [$approvedSnapshot, $enabledSnapshot];
        }

        foreach ($audits as $action => [$beforeSnapshot, $afterSnapshot]) {
            $rule->audits()->updateOrCreate(
                ['action' => $action],
                [
                    'actor_id' => $admin->id,
                    'before_snapshot' => $beforeSnapshot,
                    'after_snapshot' => $afterSnapshot,
                ],
            );
        }
    }

    /**
     * @param  array<string, mixed>  $ruleData
     * @param  array<string, mixed>  $sourceData
     * @return array<string, mixed>
     */
    private function ruleSnapshot(
        array $ruleData,
        array $sourceData,
        RuleStatus $status,
        bool $enabled,
        ?CarbonInterface $reviewedAt,
        ?int $reviewedBy,
    ): array {
        return [
            'stable_key' => $ruleData['stable_key'],
            'revision' => 1,
            'marker_key' => $ruleData['marker_key'],
            'expected_value' => $ruleData['expected_value'],
            'name' => $ruleData['name'],
            'description' => $ruleData['description'],
            'scientific_rationale' => $ruleData['scientific_rationale'],
            'interpretation' => $ruleData['interpretation'],
            'evidence_classification' => 'candidate',
            'status' => $status->value,
            'enabled' => $enabled,
            'reviewed_by' => $reviewedBy,
            'reviewed_at' => $reviewedAt?->toIso8601String(),
            'sources' => [[
                'title' => $sourceData['title'],
                'url' => $sourceData['url'],
                'doi' => null,
                'published_on' => null,
                'evidence_notes' => $sourceData['evidence_notes'],
                'reviewed_on' => null,
            ]],
        ];
    }
}
