<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'job_title',
        'job_description',
        'employment_type',
        'work_setup',
        'salary_min',
        'salary_max',
        'job_url',
        'status',
        'applied_at',
        'next_follow_up_at',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'applied_at' => 'date',
        'next_follow_up_at' => 'date',
    ];

    // Get the company that owns the job application.
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Get the user that owns the job application.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
