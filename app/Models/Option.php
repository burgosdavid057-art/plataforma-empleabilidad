<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $fillable = ['question_id', 'option_text', 'score_value', 'order_index'];

    protected $casts = ['score_value' => 'float'];

    public function question() { return $this->belongsTo(Question::class); }
}
