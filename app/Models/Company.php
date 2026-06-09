<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'user_id', 'company_name', 'nit', 'industry', 'company_size',
        'website', 'description', 'logo_path', 'is_verified',
    ];

    protected $casts = ['is_verified' => 'boolean'];

    public function user()     { return $this->belongsTo(User::class); }
    public function vacancies() { return $this->hasMany(Vacancy::class); }
}
