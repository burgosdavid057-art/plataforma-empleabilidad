<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'date_of_birth', 'gender', 'city', 'state', 'country',
        'linkedin_url', 'portfolio_url', 'professional_summary',
        'cv_path', 'cv_original_name', 'is_visible_to_companies',
    ];

    protected $casts = [
        'date_of_birth'           => 'date',
        'is_visible_to_companies' => 'boolean',
    ];

    public function user()         { return $this->belongsTo(User::class); }
    public function academicHistories() { return $this->hasMany(AcademicHistory::class); }
    public function workExperiences()   { return $this->hasMany(WorkExperience::class); }
    public function candidateEvaluations() { return $this->hasMany(CandidateEvaluation::class); }

    public function appliedVacancies() {
        return $this->belongsToMany(Vacancy::class, 'vacancy_candidates')
            ->withPivot('status', 'notes', 'cover_letter', 'applied_at')
            ->withTimestamps();
    }

    public function latestReport()
    {
        // Compatible con MariaDB (evita latestOfMany que genera subqueries incompatibles)
        return $this->hasOneThrough(
            Report::class,
            CandidateEvaluation::class,
            'candidate_profile_id',
            'candidate_evaluation_id',
        );
    }

    public function getCompletionPercentageAttribute(): int
    {
        $checks = [
            filled($this->phone),
            filled($this->date_of_birth),
            filled($this->professional_summary),
            $this->academicHistories()->exists(),
            $this->workExperiences()->exists(),
            filled($this->cv_path),
        ];

        return (int) (collect($checks)->filter()->count() / count($checks) * 100);
    }
}
