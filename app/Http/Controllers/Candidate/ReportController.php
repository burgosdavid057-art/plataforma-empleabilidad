<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ReportGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function show(Request $request, Report $report)
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile && $report->candidateEvaluation->candidate_profile_id === $profile->id, 403);

        $report->load('candidateEvaluation.evaluation');

        return view('candidate.report.show', compact('report'));
    }

    public function downloadPdf(Request $request, Report $report, ReportGeneratorService $generator)
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile && $report->candidateEvaluation->candidate_profile_id === $profile->id, 403);

        if (! $report->pdf_path || ! Storage::disk('private')->exists($report->pdf_path)) {
            $generator->generatePdf($report);
            $report->refresh();
        }

        return Storage::disk('private')->download($report->pdf_path, 'reporte-empleabilidad.pdf');
    }

    public function toggleVisibility(Request $request)
    {
        $profile = $request->user()->candidateProfile;
        $profile->update(['is_visible_to_companies' => ! $profile->is_visible_to_companies]);

        $status = $profile->is_visible_to_companies ? 'visible' : 'oculto';

        return back()->with('success', "Tu perfil ahora está {$status} para las empresas.");
    }
}
