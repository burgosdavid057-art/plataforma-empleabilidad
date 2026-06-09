<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Vacancy;
use App\Services\LlmRankingService;
use Illuminate\Http\Request;

class AiRankingController extends Controller
{
    public function __construct(private readonly LlmRankingService $rankingService) {}

    /**
     * Muestra el ranking IA de candidatos para una vacante específica.
     */
    public function show(Request $request, Vacancy $vacancy)
    {
        // Solo la empresa dueña puede ver el ranking
        abort_unless($vacancy->company_id === $request->user()->company?->id, 403);

        // Todos los candidatos visibles con sus reportes (eager load)
        $candidates = CandidateProfile::query()
            ->where('is_visible_to_companies', true)
            ->with([
                'user',
                'latestReport',
                'workExperiences',
                'academicHistories',
            ])
            ->get();

        $apiKeyMissing = blank(config('services.groq.api_key'));

        if ($apiKeyMissing) {
            return view('company.ai-ranking.show', [
                'vacancy'       => $vacancy,
                'ranked'        => [],
                'summary'       => null,
                'vacancyTips'   => [],
                'hiringAdvice'  => null,
                'model'         => null,
                'cached'        => false,
                'withoutReport' => $candidates->count(),
                'error'         => 'GROQ_API_KEY no está configurado en el archivo .env.',
            ]);
        }

        try {
            $result = $this->rankingService->rankCandidates($vacancy, $candidates);

            return view('company.ai-ranking.show', [
                'vacancy'       => $vacancy,
                'ranked'        => $result['ranked'],
                'summary'       => $result['summary']       ?? null,
                'vacancyTips'   => $result['vacancy_tips']  ?? [],
                'hiringAdvice'  => $result['hiring_advice'] ?? null,
                'model'         => $result['model'],
                'cached'        => $result['cached'],
                'withoutReport' => $result['without_report'] ?? 0,
                'error'         => null,
            ]);

        } catch (\RuntimeException $e) {
            return view('company.ai-ranking.show', [
                'vacancy'       => $vacancy,
                'ranked'        => [],
                'summary'       => null,
                'vacancyTips'   => [],
                'hiringAdvice'  => null,
                'model'         => null,
                'cached'        => false,
                'withoutReport' => 0,
                'error'         => $e->getMessage(),
            ]);
        }
    }

    /**
     * Fuerza regenerar el ranking (invalida caché y redirige).
     */
    public function refresh(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->company_id === $request->user()->company?->id, 403);

        // Invalida solo las keys de esta vacante (patron)
        \Illuminate\Support\Facades\Cache::forget('ai_ranking_v2_' . $vacancy->id . '_' . md5(
            \App\Models\CandidateProfile::where('is_visible_to_companies', true)
                ->pluck('id')->sort()->implode(',')
        ));
        return redirect()->route('company.vacancies.ai-ranking', $vacancy)
            ->with('success', 'Ranking actualizado con los datos más recientes.');
    }

}
