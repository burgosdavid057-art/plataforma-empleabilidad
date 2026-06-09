<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'title', 'description', 'instructions', 'time_limit_minutes', 'is_active', 'version',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function questions() { return $this->hasMany(Question::class)->orderBy('order_index'); }
}
