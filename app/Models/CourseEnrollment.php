<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseEnrollment extends Model
{
    protected $fillable = [
        'course_id',
        'user_id',
        'status',
        'payment_status',
        'paid_amount',
        'total_amount',
        'enrolled_at',
        'completed_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
 public function payments()
{
    return $this->hasMany(CoursePayment::class, 'enrollment_id');
}

public function pendingPayments()
{
    return $this->payments()->where('status', 'pending');
}

public function approvedPayments()
{
    return $this->payments()->where('status', 'approved');
}

 








}
