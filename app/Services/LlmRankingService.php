<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmRankingService
{
    private string $apiKey;
    private string $baseUrl;
    private string $model;

    public function __construct()
    {
        $this->apiKey  = config('services.groq.api_key');
        $this->baseUrl = config('services.groq.base_url');
        $this->model   = config('services.groq.model');
    }

    /**
     * Analiza candidatos para una vacante: ranking + recomendaciones estrategicas.
     * Resultado cacheado 24h por vacancy+candidatos.
     */
    public function rankCandidates(Vacancy $vacancy, \Illuminate\Support\Collection $candidates): array
    {
        $withReport = $candidates->filter(fn($c) => $c->latestReport !== null);

        if ($withReport->isEmpty()) {
            return [
                'ranked'         => [],
                'summary'        => null,
                'vacancy_tips'   => [],
                'hiring_advice'  => null,
                'model'          => $this->model,
                'cached'         => false,
                'without_report' => $candidates->count(),
            ];
        }

        $cacheKey = 'ai_ranking_v2_' . $vacancy->id . '_' . md5($withReport->pluck('id')->sort()->implode(','));

        $result = Cache::remember($cacheKey, now()->addHours(24), function () use ($vacancy, $withReport) {
            return $this->callLlm($vacancy, $withReport);
        });

        $profileMap = $candidates->keyBy('id');

        $ranked = collect($result['rankings'] ?? [])
            ->map(function ($item) use ($profileMap) {
                $profile = $profileMap->get($item['candidate_profile_id']);
                return $profile ? array_merge($item, ['profile' => $profile]) : null;
            })
            ->filter()
            ->values()
            ->all();

        return [
            'ranked'         => $ranked,
            'summary'        => $result['summary']        ?? null,
            'vacancy_tips'   => $result['vacancy_tips']   ?? [],
            'hiring_advice'  => $result['hiring_advice']  ?? null,
            'model'          => $this->model,
            'cached'         => Cache::has($cacheKey),
            'without_report' => $candidates->count() - $withReport->count(),
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function callLlm(Vacancy $vacancy, \Illuminate\Support\Collection $candidates): array
    {
        $systemPrompt = 'Eres un consultor senior de Recursos Humanos y seleccion de personal. '
            . 'Analizas candidatos evaluados y generas recomendaciones estrategicas para empleadores. '
            . 'Devuelves UNICAMENTE JSON valido. Sin markdown, sin bloques de codigo, sin texto fuera del JSON.';

        $candidatesPayload = $candidates->map(function (CandidateProfile $c): array {
            $report = $c->latestReport;
            return [
                'candidate_profile_id' => $c->id,
                'city'                 => $c->city ?? 'No especificado',
                'country'              => $c->country ?? 'No especificado',
                'professional_summary' => $c->professional_summary ?? 'No especificado',
                'overall_score'        => round($report->overall_score, 1),
                'competency_scores'    => $report->competency_scores,
                'strengths'            => $report->strengths,
                'improvement_areas'    => $report->improvement_areas,
            ];
        })->values()->all();

        $vacancyJson = json_encode([
            'title'        => $vacancy->title,
            'description'  => $vacancy->description,
            'requirements' => $vacancy->requirements,
            'location'     => $vacancy->location,
            'modality'     => $vacancy->modality,
        ], JSON_UNESCAPED_UNICODE);

        $candidatesJson = json_encode($candidatesPayload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $schema = json_encode([
            'rankings' => [
                [
                    'candidate_profile_id'    => 'integer',
                    'match_score'             => 'integer 0-100',
                    'justification'           => 'string: 2-3 oraciones sobre compatibilidad con el puesto',
                    'key_strengths_for_role'  => ['string', 'string'],
                    'main_concerns'           => ['string'],
                    'recommendation'          => 'highly_recommended | consider | not_recommended',
                    'interview_questions'     => ['string: pregunta especifica para evaluar a este candidato en entrevista'],
                ],
            ],
            'summary'       => 'string: parrafo describiendo el pool y el mejor candidato general',
            'vacancy_tips'  => [
                'string: recomendacion para mejorar la descripcion o requisitos de la vacante',
                'string: sugerencia sobre el perfil ideal o rango salarial',
            ],
            'hiring_advice' => 'string: consejo estrategico para tomar la mejor decision de contratacion con este pool especifico',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $userPrompt = "Analiza los siguientes candidatos para la vacante y devuelve el JSON con el esquema exacto indicado.\n\n"
            . "VACANTE:\n" . $vacancyJson . "\n\n"
            . "CANDIDATOS:\n" . $candidatesJson . "\n\n"
            . "ESQUEMA DE RESPUESTA (devuelve exactamente esta estructura):\n" . $schema . "\n\n"
            . "Ordena el array rankings de mayor a menor match_score. "
            . "Genera 2 preguntas de entrevista especificas por candidato basadas en sus areas de mejora. "
            . "vacancy_tips debe tener entre 2 y 4 sugerencias accionables. "
            . "Responde SOLO con JSON valido.";

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(45)
                ->post("{$this->baseUrl}/chat/completions", [
                    'model'           => $this->model,
                    'temperature'     => 0.25,
                    'max_tokens'      => 3000,
                    'messages'        => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user',   'content' => $userPrompt],
                    ],
                    'response_format' => ['type' => 'json_object'],
                ]);

            if ($response->failed()) {
                Log::error('LlmRankingService: API error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                throw new \RuntimeException('Error del servicio de IA (HTTP ' . $response->status() . ').');
            }

            $content = $response->json('choices.0.message.content');
            $decoded = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE || !isset($decoded['rankings'])) {
                Log::error('LlmRankingService: JSON invalido', ['content' => $content]);
                throw new \RuntimeException('La IA devolvio una respuesta con formato invalido.');
            }

            return $decoded;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('LlmRankingService: Connection error', ['error' => $e->getMessage()]);
            throw new \RuntimeException('No se pudo conectar al servicio de IA.');
        }
    }
}
