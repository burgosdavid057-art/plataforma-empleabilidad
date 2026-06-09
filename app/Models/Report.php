<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'candidate_evaluation_id', 'overall_score', 'competency_scores',
        'strengths', 'improvement_areas', 'recommendations', 'pdf_path', 'generated_at',
    ];

    protected $casts = [
        'competency_scores' => 'array',
        'strengths'         => 'array',
        'improvement_areas' => 'array',
        'recommendations'   => 'array',
        'generated_at'      => 'datetime',
        'overall_score'     => 'float',
    ];

    public function candidateEvaluation()
    {
        return $this->belongsTo(CandidateEvaluation::class);
    }

    public function candidateProfile()
    {
        return $this->hasOneThrough(
            CandidateProfile::class,
            CandidateEvaluation::class,
            'id',
            'id',
            'candidate_evaluation_id',
            'candidate_profile_id'
        );
    }

    public function getScoreLabelAttribute(): string
    {
        return match(true) {
            $this->overall_score >= 85 => 'Excelente',
            $this->overall_score >= 70 => 'Bueno',
            $this->overall_score >= 50 => 'Regular',
            default                    => 'Necesita mejorar',
        };
    }

    public function getScoreColorAttribute(): string
    {
        return match(true) {
            $this->overall_score >= 85 => 'green',
            $this->overall_score >= 70 => 'blue',
            $this->overall_score >= 50 => 'yellow',
            default                    => 'red',
        };
    }
}
