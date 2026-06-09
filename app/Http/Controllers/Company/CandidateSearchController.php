<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Report;
use Illuminate\Http\Request;

class CandidateSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = CandidateProfile::query()
            ->where('is_visible_to_companies', true)
            ->with(['user', 'latestReport']);

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('min_score')) {
            $query->whereHas('candidateEvaluations.report', function ($q) use ($request) {
                $q->where('overall_score', '>=', (float) $request->min_score);
            });
        }

        if ($request->filled('competency')) {
            $comp = $request->competency;
            $query->whereHas('candidateEvaluations.report', function ($q) use ($comp) {
                $q->whereRaw("JSON_EXTRACT(competency_scores, ?) >= 70", ["\$.{$comp}"]);
            });
        }

        $candidates = $query->paginate(12)->withQueryString();

        return view('company.candidates.index', compact('candidates'));
    }

    public function show(Request $request, CandidateProfile $candidateProfile)
    {
        abort_unless($candidateProfile->is_visible_to_companies, 403);

        $candidateProfile->load(['user', 'academicHistories', 'workExperiences', 'candidateEvaluations.report']);
        $latestReport = $candidateProfile->candidateEvaluations->last()?->report;

        return view('company.candidates.show', compact('candidateProfile', 'latestReport'));
    }

    public function saveToVacancy(Request $request, CandidateProfile $candidateProfile)
    {
        abort_unless($candidateProfile->is_visible_to_companies, 403);

        $request->validate([
            'vacancy_id' => ['required', 'exists:vacancies,id'],
        ]);

        $company  = $request->user()->company;
        $vacancy  = $company->vacancies()->findOrFail($request->vacancy_id);

        $vacancy->candidates()->syncWithoutDetaching([$candidateProfile->id => ['status' => 'saved']]);

        return back()->with('success', 'Candidato guardado en la vacante.');
    }
}
