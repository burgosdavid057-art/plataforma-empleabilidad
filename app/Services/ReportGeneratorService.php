<?php

namespace App\Services;

use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReportGeneratorService
{
    public function generatePdf(Report $report): string
    {
        $report->load([
            'candidateEvaluation.candidateProfile.user',
            'candidateEvaluation.evaluation',
        ]);

        $pdf = Pdf::loadView('pdf.report', ['report' => $report])
            ->setPaper('a4', 'portrait');

        $dir  = "reports/{$report->candidateEvaluation->candidate_profile_id}";
        $path = "{$dir}/report_{$report->id}.pdf";

        Storage::disk('private')->put($path, $pdf->output());

        $report->update(['pdf_path' => $path]);

        return $path;
    }
}
