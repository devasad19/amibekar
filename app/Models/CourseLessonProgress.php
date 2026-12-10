<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLessonProgress extends Model
{
    protected $fillable = [
        'lesson_id',
        'user_id',
        'is_completed',
        'watched_seconds',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
 

 







}
