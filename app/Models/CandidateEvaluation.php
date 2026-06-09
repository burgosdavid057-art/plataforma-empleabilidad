<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateEvaluation extends Model
{
    protected $fillable = [
        'candidate_profile_id', 'evaluation_id', 'started_at', 'completed_at',
        'total_score', 'status',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
        'total_score'  => 'float',
    ];

    public function candidateProfile() { return $this->belongsTo(CandidateProfile::class); }
    public function evaluation()       { return $this->belongsTo(Evaluation::class); }
    public function answers()          { return $this->hasMany(Answer::class); }
    public function report()           { return $this->hasOne(Report::class); }
}
