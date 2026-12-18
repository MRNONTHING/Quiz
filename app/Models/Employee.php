<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'created_by',
        'first_name',
        'last_name',
        'age',
        'national_code',
        'email',
        'unique_token',
        'attempts_used',
        'score',
        'is_passed',
        'completed_at',
        'quiz_timer',
        'started_at'
    ];



    protected $casts = [
        'is_passed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
