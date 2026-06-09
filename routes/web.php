<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isCandidate()) return redirect()->route('candidate.profile.edit');
    if ($user->isCompany())   return redirect()->route('company.vacancies.index');
    if ($user->isAdmin())     return redirect()->route('admin.dashboard');
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Candidate routes
Route::middleware(['auth', 'verified', 'candidate'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('profile/edit', [\App\Http\Controllers\Candidate\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [\App\Http\Controllers\Candidate\ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/academic', [\App\Http\Controllers\Candidate\ProfileController::class, 'updateAcademic'])->name('profile.academic');
    Route::post('profile/experience', [\App\Http\Controllers\Candidate\ProfileController::class, 'updateExperience'])->name('profile.experience');
    Route::get('cv/download', [\App\Http\Controllers\Candidate\ProfileController::class, 'downloadCv'])->name('cv.download');

    // Vacantes disponibles para candidatos
    Route::get('vacancies', [\App\Http\Controllers\Candidate\VacancyController::class, 'index'])->name('vacancies.index');
    Route::get('vacancies/{vacancy}', [\App\Http\Controllers\Candidate\VacancyController::class, 'show'])->name('vacancies.show');
    Route::post('vacancies/{vacancy}/apply', [\App\Http\Controllers\Candidate\VacancyController::class, 'apply'])->name('vacancies.apply');
    Route::delete('vacancies/{vacancy}/withdraw', [\App\Http\Controllers\Candidate\VacancyController::class, 'withdraw'])->name('vacancies.withdraw');

    Route::get('evaluation', [\App\Http\Controllers\Candidate\EvaluationController::class, 'index'])->name('evaluation.index');
    Route::post('evaluation/{evaluation}/start', [\App\Http\Controllers\Candidate\EvaluationController::class, 'start'])->name('evaluation.start');
    Route::get('evaluation/{candidateEvaluation}', [\App\Http\Controllers\Candidate\EvaluationController::class, 'show'])->name('evaluation.show');
    Route::post('evaluation/{candidateEvaluation}/answer', [\App\Http\Controllers\Candidate\EvaluationController::class, 'saveAnswer'])->name('evaluation.answer');
    Route::post('evaluation/{candidateEvaluation}/submit', [\App\Http\Controllers\Candidate\EvaluationController::class, 'submit'])->name('evaluation.submit');

    Route::get('report/{report}', [\App\Http\Controllers\Candidate\ReportController::class, 'show'])->name('report.show');
    Route::get('report/{report}/pdf', [\App\Http\Controllers\Candidate\ReportController::class, 'downloadPdf'])->name('report.pdf');
    Route::post('profile/visibility', [\App\Http\Controllers\Candidate\ReportController::class, 'toggleVisibility'])->name('profile.visibility');
});

// Company routes
Route::middleware(['auth', 'verified', 'company'])->prefix('company')->name('company.')->group(function () {
    Route::get('profile/edit', [\App\Http\Controllers\Company\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [\App\Http\Controllers\Company\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('vacancies', \App\Http\Controllers\Company\VacancyController::class);

    Route::get('candidates', [\App\Http\Controllers\Company\CandidateSearchController::class, 'index'])->name('candidates.index');
    Route::get('candidates/{candidateProfile}', [\App\Http\Controllers\Company\CandidateSearchController::class, 'show'])->name('candidates.show');
    Route::post('candidates/{candidateProfile}/save', [\App\Http\Controllers\Company\CandidateSearchController::class, 'saveToVacancy'])->name('candidates.save');

    // Postulantes por vacante
    Route::get('vacancies/{vacancy}/applicants', [\App\Http\Controllers\Company\ApplicantsController::class, 'index'])->name('vacancies.applicants');
    Route::patch('vacancies/{vacancy}/applicants/{profile}/status', [\App\Http\Controllers\Company\ApplicantsController::class, 'updateStatus'])->name('vacancies.applicants.status');

    // IA Ranking por vacante
    Route::get('vacancies/{vacancy}/ai-ranking', [\App\Http\Controllers\Company\AiRankingController::class, 'show'])->name('vacancies.ai-ranking');
    Route::post('vacancies/{vacancy}/ai-ranking/refresh', [\App\Http\Controllers\Company\AiRankingController::class, 'refresh'])->name('vacancies.ai-ranking.refresh');
});

// Admin routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');

    Route::get('evaluations', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'index'])->name('evaluations.index');
    Route::get('evaluations/create', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'create'])->name('evaluations.create');
    Route::post('evaluations', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'store'])->name('evaluations.store');
    Route::get('evaluations/{evaluation}/edit', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'edit'])->name('evaluations.edit');
    Route::put('evaluations/{evaluation}', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'update'])->name('evaluations.update');
    Route::post('evaluations/{evaluation}/questions', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'storeQuestion'])->name('evaluations.questions.store');
    Route::delete('questions/{question}', [\App\Http\Controllers\Admin\EvaluationBuilderController::class, 'destroyQuestion'])->name('questions.destroy');
});

require __DIR__.'/auth.php';
