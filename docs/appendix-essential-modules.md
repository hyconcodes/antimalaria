# APPENDIX: ESSENTIAL MODULE CODE SNIPPETS

This appendix presents short excerpts from three core application modules: marker-rule evaluation, assessment creation, and rule activation with audit recording.

## A. Marker-Rule Evaluation

The assessment engine compares each known marker call with the expected value of an approved, enabled rule. Missing or unsupported calls are recorded as insufficient input.

```php
if ($isKnownCall && $call === $rule['expected_value']) {
    $matchStatus = 'matched';
} elseif (! $isKnownCall) {
    $matchStatus = 'insufficient_input';
    $hasIncompleteEvaluation = true;
} else {
    $matchStatus = 'not_matched';
}
```

Source module: [`ResistanceAssessmentEngine.php`](../app/Domain/ResistanceAssessment/ResistanceAssessmentEngine.php)

## B. Assessment Creation and Snapshot Persistence

The application evaluates submitted marker calls against the selected rules, then saves the result and its evaluation snapshot under the signed-in user's account. The submission token makes repeated submissions idempotent.

```php
$result = $this->engine->evaluate($input['marker_calls'], $rules);

return $user->assessments()->firstOrCreate(
    ['submission_token' => $submissionToken],
    [
        'sample_reference' => $input['sample_reference'],
        'collection_date' => $input['collection_date'],
        'notes' => $input['notes'],
        'input_snapshot' => $inputSnapshot,
        'result_code' => $result->outcome,
        'result_explanation' => $result->explanation,
        'rule_set_version' => $result->ruleSetVersion,
        'evaluation_snapshot' => $result->toSnapshot(),
        'assessed_at' => now(),
    ],
);
```

Source module: [`CreateAssessment.php`](../app/Actions/ResistanceAssessment/CreateAssessment.php)

## C. Rule Activation and Audit Recording

Activating a rule retires an already-enabled revision with the same stable key, enables the selected rule, and records the changes within a database transaction.

```php
DB::transaction(function () use ($rule): void {
    $previousRules = AssessmentRule::query()
        ->with('sources')
        ->where('stable_key', $rule->stable_key)
        ->where('enabled', true)
        ->where('id', '!=', $rule->id)
        ->lockForUpdate()
        ->get();

    foreach ($previousRules as $previousRule) {
        $before = $this->ruleSnapshot($previousRule);
        $previousRule->update([
            'status' => RuleStatus::Retired,
            'enabled' => false,
        ]);
        $this->writeAudit($previousRule->fresh('sources'), 'superseded_by_new_revision', $before);
    }

    $before = $this->ruleSnapshot($rule);
    $rule->update(['enabled' => true]);
    $this->writeAudit($rule->fresh('sources'), 'enabled', $before);
});
```

Source module: [`Rule catalogue Livewire component`](../resources/views/pages/admin/rules/⚡index.blade.php)
