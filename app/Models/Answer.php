<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'candidate_evaluation_id', 'question_id', 'selected_option_id',
        'text_answer', 'score_awarded',
    ];

    protected $casts = ['score_awarded' => 'float'];

    public function candidateEvaluation() { return $this->belongsTo(CandidateEvaluation::class); }
    public function question()            { return $this->belongsTo(Question::class); }
    public function selectedOption()      { return $this->belongsTo(Option::class, 'selected_option_id'); }
}
