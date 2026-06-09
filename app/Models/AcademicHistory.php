<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicHistory extends Model
{
    protected $fillable = [
        'candidate_profile_id', 'institution', 'degree', 'field_of_study',
        'start_date', 'end_date', 'is_current', 'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_current' => 'boolean',
    ];

    public function candidateProfile()
    {
        return $this->belongsTo(CandidateProfile::class);
    }
}
