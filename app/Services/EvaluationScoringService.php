<?php

namespace App\Services;

use App\Models\CandidateEvaluation;
use App\Models\Report;

class EvaluationScoringService
{
    public function score(CandidateEvaluation $candidateEvaluation): Report
    {
        $weights    = config('evaluation.weights');
        $strengthT  = config('evaluation.strength_threshold', 70);
        $improvT    = config('evaluation.improvement_threshold', 50);
        $recsConfig = config('evaluation.recommendations');

        $answers = $candidateEvaluation->answers()->with(['question.options', 'selectedOption'])->get();

        // Group by category
        $byCategory = [];
        foreach ($answers as $answer) {
            $cat = $answer->question->category;
            $byCategory[$cat][] = $answer;
        }

        $competencyScores = [];
        foreach ($byCategory as $category => $categoryAnswers) {
            $awarded    = 0;
            $maxPossible = 0;

            foreach ($categoryAnswers as $answer) {
                $question = $answer->question;

                if ($question->question_type === 'text') {
                    continue;
                }

                if ($question->question_type === 'multiple') {
                    // Multiple answers per question are stored as separate Answer rows
                    $awarded     += (float) ($answer->score_awarded ?? $answer->selectedOption?->score_value ?? 0);
                    $maxPossible += $question->options->sum('score_value');
                } else {
                    $awarded     += (float) ($answer->score_awarded ?? $answer->selectedOption?->score_value ?? 0);
                    $maxPossible += $question->options->max('score_value') ?? 0;
                }
            }

            $competencyScores[$category] = $maxPossible > 0
                ? round(($awarded / $maxPossible) * 100, 2)
                : 0;
        }

        // Weighted overall score
        $overallScore = 0;
        $totalWeight  = 0;
        foreach ($competencyScores as $category => $score) {
            $weight        = $weights[$category] ?? (1 / count($competencyScores));
            $overallScore += $score * $weight;
            $totalWeight  += $weight;
        }
        if ($totalWeight > 0) {
            $overallScore = round($overallScore / $totalWeight, 2);
        }

        // Classify strengths / improvement areas
        $strengths        = array_keys(array_filter($competencyScores, fn($s) => $s >= $strengthT));
        $improvementAreas = array_keys(array_filter($competencyScores, fn($s) => $s < $improvT));

        // Map to recommendation texts
        $recommendations = [];
        foreach ($improvementAreas as $area) {
            $score = $competencyScores[$area];
            $band  = $score < 30 ? 'low' : ($score < $improvT ? 'low' : 'mid');
            $recommendations[$area] = $recsConfig[$area][$band] ?? null;
        }
        // Add high-band recs for strengths
        foreach ($strengths as $area) {
            $recommendations[$area] = $recsConfig[$area]['high'] ?? null;
        }
        $recommendations = array_filter($recommendations);

        // Update total_score on the evaluation record
        $candidateEvaluation->update([
            'total_score'  => $overallScore,
            'completed_at' => now(),
            'status'       => 'completed',
        ]);

        return Report::updateOrCreate(
            ['candidate_evaluation_id' => $candidateEvaluation->id],
            [
                'overall_score'     => $overallScore,
                'competency_scores' => $competencyScores,
                'strengths'         => $strengths,
                'improvement_areas' => $improvementAreas,
                'recommendations'   => $recommendations,
                'generated_at'      => now(),
            ]
        );
    }
}
