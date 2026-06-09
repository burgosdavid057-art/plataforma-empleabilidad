<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'company_id', 'title', 'description', 'requirements',
        'location', 'modality', 'salary_range', 'status',
    ];

    public function company()    { return $this->belongsTo(Company::class); }

    public function candidates() {
        return $this->belongsToMany(CandidateProfile::class, 'vacancy_candidates')
            ->withPivot('status', 'notes', 'cover_letter', 'applied_at')
            ->withTimestamps();
    }

    public function applicants() {
        return $this->belongsToMany(CandidateProfile::class, 'vacancy_candidates')
            ->withPivot('status', 'notes', 'cover_letter', 'applied_at')
            ->wherePivot('status', 'applied')
            ->withTimestamps();
    }
}
