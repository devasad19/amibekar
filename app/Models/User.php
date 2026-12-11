<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use App\Models\UserProfile;
use App\Models\Role;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | User Profile
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    /*
    |--------------------------------------------------------------------------
    | User Roles
    |--------------------------------------------------------------------------
    */

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot(['status', 'activated_at'])
            ->withTimestamps();
    }

    public function activeRoles()
    {
        return $this->roles()->wherePivot('status', 'active');
    }

    public function hasRole(string $slug): bool
    {
        return $this->activeRoles()
            ->where('roles.slug', $slug)
            ->exists();
    }



public function currentRole()
{
    return $this->activeRoles()
        ->where('roles.id', session('active_role_id'))
        ->first();
}
public function roleProfiles()
{
    return $this->hasMany(RoleProfile::class);
}



public function organizations(): BelongsToMany
{
    return $this->belongsToMany(
        Organization::class,
        'organization_users'
    )->withPivot([
        'id',
        'role',
        'status',
    ])->withTimestamps();
}

public function employerOrganization(): ?Organization
{
    return $this->organizations()
        ->wherePivot('role', 'owner')
        ->wherePivot('status', 'active')
        ->first();
}

public function postedJobs(): HasMany
{
    return $this->hasMany(Job::class, 'posted_by');
}
public function workPosts()
{
    return $this->hasMany(\App\Models\WorkPost::class, 'posted_by');
}

public function workApplications()
{
    return $this->hasMany(\App\Models\WorkApplication::class);
}
public function trainerCourses()
{
    return $this->hasMany(\App\Models\Course::class, 'trainer_id');
}

public function courseEnrollments()
{
    return $this->hasMany(\App\Models\CourseEnrollment::class);
}

public function coursePayments()
{
    return $this->hasMany(CoursePayment::class);
}

public function trainerPaymentMethods()
{
    return $this->hasMany(TrainerPaymentMethod::class);
}

public function lessonProgress()
{
    return $this->hasMany(CourseLessonProgress::class, 'user_id');
}
public function entrepreneurProducts()
{
    return $this->hasMany(Product::class);
}

public function businessPosts()
{
    return $this->hasMany(BusinessPost::class);
}

public function businessApplications()
{
    return $this->hasMany(BusinessApplication::class);
}

// বিনিয়োগকারীর প্রকাশিত অফার
public function investmentOffers(): HasMany
{
    return $this->hasMany(InvestmentOffer::class);
}

// বিনিয়োগ প্রত্যাশীর প্রকাশিত আবেদন
public function investmentRequests(): HasMany
{
    return $this->hasMany(InvestmentRequest::class);
}

// ব্যবহারকারীর পাঠানো প্রস্তাব
public function sentInvestmentProposals(): HasMany
{
    return $this->hasMany(
        InvestmentProposal::class,
        'sender_user_id'
    );
}

// ব্যবহারকারীর কাছে আসা প্রস্তাব
public function receivedInvestmentProposals(): HasMany
{
    return $this->hasMany(
        InvestmentProposal::class,
        'receiver_user_id'
    );
}




}
