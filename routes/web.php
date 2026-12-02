<?php

use App\Enums\RuleStatus;
use App\Models\AssessmentRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/seed', function (Request $request) {
    $configuredToken = config('resistance-assessment.seed_token');
    $providedToken = $request->query('token');

    if (! is_string($configuredToken) || $configuredToken === ''
        || ! is_string($providedToken) || ! hash_equals($configuredToken, $providedToken)) {
        abort(404);
    }

    try {
        Artisan::call('db:seed');
    } catch (Throwable $exception) {
        return response('Seeding failed: '.$exception->getMessage(), 500, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    return response(Artisan::output(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->middleware('throttle:3,1')->name('seed');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $user = auth()->user();

        return view('dashboard', [
            'totalAssessments' => $user->assessments()->count(),
            'recentAssessments' => $user->assessments()
                ->orderByDesc('assessed_at')
                ->orderByDesc('id')
                ->limit(6)
                ->get(),
            'outcomeCounts' => $user->assessments()
                ->select('result_code')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('result_code')
                ->pluck('total', 'result_code'),
            'activeRuleCount' => AssessmentRule::query()
                ->where('status', RuleStatus::Approved->value)
                ->where('enabled', true)
                ->count(),
        ]);
    })->name('dashboard');

    Route::livewire('assessments/create', 'pages::assessments.create')->name('assessments.create');
    Route::livewire('assessments', 'pages::assessments.index')->name('assessments.index');
    Route::livewire('assessments/{assessmentId}', 'pages::assessments.show')->name('assessments.show');
    Route::livewire('admin/rules', 'pages::admin.rules.index')
        ->middleware('can:viewAny,'.AssessmentRule::class)
        ->name('admin.rules.index');
});

require __DIR__.'/settings.php';
