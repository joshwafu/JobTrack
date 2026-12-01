<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'company_website',
        'company_email',
        'company_description',
    ];

    // A company belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // A company has many job applications
    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
