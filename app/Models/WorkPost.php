<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkPost extends Model
{
    use HasFactory, SoftDeletes;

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

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'workers_needed' => 'integer',
        'work_date' => 'date',
        'application_deadline' => 'date',
    ];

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
        return $this->hasMany(WorkApplication::class, 'work_post_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
