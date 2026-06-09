<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'evaluation_id', 'question_text', 'question_type', 'category', 'order_index',
    ];

    public function evaluation() { return $this->belongsTo(Evaluation::class); }
    public function options()    { return $this->hasMany(Option::class)->orderBy('order_index'); }
    public function answers()    { return $this->hasMany(Answer::class); }

    public function getMaxScoreAttribute(): float
    {
        if (in_array($this->question_type, ['text'])) {
            return 0;
        }
        if ($this->question_type === 'multiple') {
            return $this->options->sum('score_value');
        }
        return $this->options->max('score_value') ?? 0;
    }
}
