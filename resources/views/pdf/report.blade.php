<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1f2937; line-height: 1.5; }
        .header { background: #4f46e5; color: white; padding: 24px 32px; }
        .header h1 { font-size: 22px; font-weight: bold; }
        .header p { font-size: 12px; opacity: 0.85; margin-top: 4px; }
        .section { padding: 20px 32px; border-bottom: 1px solid #e5e7eb; }
        .section-title { font-size: 14px; font-weight: bold; color: #374151; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em; }
        .score-box { text-align: center; padding: 20px; background: #f9fafb; border-radius: 8px; }
        .score-number { font-size: 48px; font-weight: bold; color: #4f46e5; }
        .score-label { font-size: 14px; color: #6b7280; margin-top: 4px; }
        table.competencies { width: 100%; border-collapse: collapse; }
        table.competencies td { padding: 6px 0; vertical-align: middle; }
        .bar-bg { background: #e5e7eb; border-radius: 4px; height: 10px; width: 100%; }
        .bar-fill { border-radius: 4px; height: 10px; }
        .bar-green  { background: #22c55e; }
        .bar-blue   { background: #3b82f6; }
        .bar-red    { background: #ef4444; }
        .rec-item { margin-bottom: 10px; padding-left: 10px; border-left: 3px solid #4f46e5; }
        .rec-area { font-size: 10px; font-weight: bold; color: #4f46e5; text-transform: uppercase; }
        .rec-text  { font-size: 11px; color: #374151; margin-top: 2px; }
        .footer { padding: 12px 32px; font-size: 10px; color: #9ca3af; text-align: center; }
        .meta-table { width: 100%; }
        .meta-table td { padding: 3px 0; font-size: 11px; }
        .meta-label { color: #6b7280; width: 140px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 10px; font-weight: bold; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red   { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="header">
    <h1>Reporte de Competencias</h1>
    <p>Plataforma de Empleabilidad &mdash; {{ $report->generated_at?->format('d/m/Y') ?? date('d/m/Y') }}</p>
</div>

<!-- Candidate info -->
<div class="section">
    <div class="section-title">Información del Candidato</div>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nombre:</td>
            <td>{{ $report->candidateEvaluation->candidateProfile->user->name }}</td>
        </tr>
        <tr>
            <td class="meta-label">Correo:</td>
            <td>{{ $report->candidateEvaluation->candidateProfile->user->email }}</td>
        </tr>
        <tr>
            <td class="meta-label">Ciudad:</td>
            <td>{{ $report->candidateEvaluation->candidateProfile->city ?? 'No especificada' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Evaluación:</td>
            <td>{{ $report->candidateEvaluation->evaluation->title }}</td>
        </tr>
        <tr>
            <td class="meta-label">Fecha evaluación:</td>
            <td>{{ $report->candidateEvaluation->completed_at?->format('d/m/Y H:i') ?? '-' }}</td>
        </tr>
    </table>
</div>

<!-- Overall score -->
<div class="section">
    <div class="section-title">Puntaje General</div>
    <div class="score-box">
        <div class="score-number">{{ number_format($report->overall_score, 1) }}</div>
        <div class="score-label">{{ $report->score_label }} / 100 puntos</div>
    </div>
</div>

<!-- Competencies -->
<div class="section">
    <div class="section-title">Competencias Evaluadas</div>
    <table class="competencies">
        @foreach($report->competency_scores ?? [] as $category => $score)
            @php
                $isStrength    = in_array($category, $report->strengths ?? []);
                $isImprovement = in_array($category, $report->improvement_areas ?? []);
                $barClass      = $isStrength ? 'bar-green' : ($isImprovement ? 'bar-red' : 'bar-blue');
            @endphp
            <tr>
                <td style="width:160px;">
                    <span style="font-size:11px; font-weight:bold; text-transform:capitalize;">
                        {{ str_replace('_', ' ', $category) }}
                    </span>
                    @if($isStrength)
                        <span class="badge badge-green" style="margin-left:4px;">Fortaleza</span>
                    @elseif($isImprovement)
                        <span class="badge badge-red" style="margin-left:4px;">Mejorar</span>
                    @endif
                </td>
                <td style="padding: 0 12px;">
                    <div class="bar-bg">
                        <div class="bar-fill {{ $barClass }}" style="width:{{ $score }}%;"></div>
                    </div>
                </td>
                <td style="width:50px; text-align:right; font-size:11px; font-weight:bold;">
                    {{ number_format($score, 1) }}%
                </td>
            </tr>
            <tr><td colspan="3" style="height:6px;"></td></tr>
        @endforeach
    </table>
</div>

<!-- Recommendations -->
@if(! empty($report->recommendations))
    <div class="section">
        <div class="section-title">Recomendaciones de Mejora</div>
        @foreach($report->recommendations as $area => $text)
            <div class="rec-item">
                <div class="rec-area">{{ str_replace('_', ' ', $area) }}</div>
                <div class="rec-text">{{ $text }}</div>
            </div>
        @endforeach
    </div>
@endif

<div class="footer">
    Este reporte es generado automáticamente por la Plataforma de Empleabilidad. Es confidencial y de uso exclusivo del candidato y las empresas autorizadas.
</div>

</body>
</html>
