<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'trainer_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'course_level',
        'course_type',
        'language',
        'price',
        'initial_payment_amount',
        'discount_price',
        'thumbnail',
        'duration_minutes',
        'status',
        'published_at',
        'views',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'published_at' => 'datetime',
        'initial_payment_amount' => 'decimal:2',
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sections()
    {
        return $this->hasMany(CourseSection::class)
            ->orderBy('sort_order');
    }
    public function payments()
{
    return $this->hasMany(CoursePayment::class);
}

    public function lessons()
    {
        return $this->hasManyThrough(
            CourseLesson::class,
            CourseSection::class,
            'course_id',
            'section_id'
        );
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'course_enrollments',
            'course_id',
            'user_id'
        )->withPivot([
            'status',
            'payment_status',
            'paid_amount',
            'enrolled_at',
            'completed_at',
        ])->withTimestamps();
    }
}
