<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\CandidateEvaluation;
use App\Models\Evaluation;
use App\Services\EvaluationScoringService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $profile    = $request->user()->candidateProfile;
        $evaluation = Evaluation::where('is_active', true)->latest()->first();
        $attempt    = $profile ? CandidateEvaluation::where('candidate_profile_id', $profile->id)->latest()->first() : null;

        return view('candidate.evaluation.index', compact('profile', 'evaluation', 'attempt'));
    }

    public function start(Request $request, Evaluation $evaluation)
    {
        $profile = $request->user()->candidateProfile;

        abort_if($profile->completion_percentage < 80, 403, 'Completa tu perfil al 80% antes de realizar la evaluación.');

        $existing = CandidateEvaluation::where('candidate_profile_id', $profile->id)
            ->where('evaluation_id', $evaluation->id)
            ->whereIn('status', ['in_progress', 'completed'])
            ->first();

        if ($existing) {
            return redirect()->route('candidate.evaluation.show', $existing);
        }

        $attempt = CandidateEvaluation::create([
            'candidate_profile_id' => $profile->id,
            'evaluation_id'        => $evaluation->id,
            'started_at'           => now(),
            'status'               => 'in_progress',
        ]);

        return redirect()->route('candidate.evaluation.show', $attempt);
    }

    public function show(Request $request, CandidateEvaluation $candidateEvaluation)
    {
        $this->authorizeAttempt($request, $candidateEvaluation);

        if ($candidateEvaluation->status === 'completed') {
            return redirect()->route('candidate.report.show', $candidateEvaluation->report);
        }

        $candidateEvaluation->load(['evaluation.questions.options', 'answers']);
        $answers = $candidateEvaluation->answers->keyBy('question_id');

        return view('candidate.evaluation.show', compact('candidateEvaluation', 'answers'));
    }

    public function saveAnswer(Request $request, CandidateEvaluation $candidateEvaluation)
    {
        $this->authorizeAttempt($request, $candidateEvaluation);
        abort_if($candidateEvaluation->status === 'completed', 403);

        $request->validate([
            'question_id'       => ['required', 'exists:questions,id'],
            'selected_option_id'=> ['nullable', 'exists:options,id'],
            'text_answer'       => ['nullable', 'string', 'max:2000'],
        ]);

        $optionId = $request->selected_option_id;
        $score    = null;
        if ($optionId) {
            $option = \App\Models\Option::find($optionId);
            $score  = $option?->score_value;
        }

        Answer::updateOrCreate(
            [
                'candidate_evaluation_id' => $candidateEvaluation->id,
                'question_id'             => $request->question_id,
            ],
            [
                'selected_option_id' => $optionId,
                'text_answer'        => $request->text_answer,
                'score_awarded'      => $score,
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function submit(Request $request, CandidateEvaluation $candidateEvaluation, EvaluationScoringService $scorer)
    {
        $this->authorizeAttempt($request, $candidateEvaluation);
        abort_if($candidateEvaluation->status === 'completed', 403);

        $report = $scorer->score($candidateEvaluation);

        // Dispatch PDF generation async
        \App\Jobs\GenerateReportPdf::dispatch($report);

        return redirect()->route('candidate.report.show', $report)->with('success', '¡Evaluación completada!');
    }

    private function authorizeAttempt(Request $request, CandidateEvaluation $attempt): void
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile && $attempt->candidate_profile_id === $profile->id, 403);
    }
}
