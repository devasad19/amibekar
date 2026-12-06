<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'posted_by',
        'organization_id',
        'category_id',
        'location_id',
        'title',
        'slug',
        'description',
        'work_type',
        'payment_type',
        'payment_amount',
        'workers_needed',
        'work_date',
        'application_deadline',
        'contact_phone',
        'status',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'payment_amount' => 'decimal:2',
            'work_date' => 'date',
            'application_deadline' => 'date',
        ];
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function applications()
    {
        return $this->hasMany(WorkApplication::class);
    }
}