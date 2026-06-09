<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\ReportGeneratorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateReportPdf implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Report $report) {}

    public function handle(ReportGeneratorService $generator): void
    {
        $generator->generatePdf($this->report);
    }
}
