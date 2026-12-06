<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'posted_by',
        'category_id',
        'location_id',

        'title',
        'slug',
        'description',
        'requirements',
        'benefits',

        'employment_type',
        'workplace_type',

        'salary_min',
        'salary_max',
        'salary_period',
        'salary_negotiable',

        'vacancies',
        'application_deadline',
        'status',
        'views',

        // Employer fields
        'education_level',
        'experience_min_years',
        'experience_max_years',
        'age_min',
        'age_max',
        'gender_preference',

        'application_method',
        'application_email',
        'application_url',
        'application_instructions',

        'contact_person',
        'contact_phone',

        'published_at',
        'approved_at',
        'approved_by',
        'rejection_reason',
    ];

    protected $casts = [
        'requirements' => 'array',
        'benefits' => 'array',
        'salary_negotiable' => 'boolean',
        'application_deadline' => 'date',
        'published_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
