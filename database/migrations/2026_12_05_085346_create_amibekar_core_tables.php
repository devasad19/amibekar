
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Roles
        |--------------------------------------------------------------------------
        */

        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 2. Locations
        |--------------------------------------------------------------------------
        */

        Schema::create('locations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('name');
            $table->string('type', 30);
            $table->string('slug')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['parent_id', 'type']);
        });


        /*
        |--------------------------------------------------------------------------
        | 3. User Profiles
        |--------------------------------------------------------------------------
        */

        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('photo')->nullable();
            $table->string('headline')->nullable();
            $table->text('bio')->nullable();

            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();

            $table->string('address')->nullable();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('education')->nullable();
            $table->string('experience_level')->nullable();

            $table->json('skills')->nullable();
            $table->string('website')->nullable();

            $table->timestamps();
        });




        /*
        |--------------------------------------------------------------------------
        | 4. User Roles
        |--------------------------------------------------------------------------
        */

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->cascadeOnDelete();

            $table->string('status')->default('active');
            $table->timestamp('activated_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'role_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 5. Categories
        |--------------------------------------------------------------------------
        */

        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->string('type')->default('job');
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['parent_id', 'type']);
        });


        /*
        |--------------------------------------------------------------------------
        | 6. Organizations
        |--------------------------------------------------------------------------
        */

        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('organization_type')->default('company');

            $table->string('logo')->nullable();
            $table->text('description')->nullable();

            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();

            $table->string('address')->nullable();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('verification_status')->default('pending');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });


        /*
        |--------------------------------------------------------------------------
        | 7. Organization Users
        |--------------------------------------------------------------------------
        */

        Schema::create('organization_users', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('role')->default('member');
            $table->string('status')->default('active');

            $table->timestamps();

            $table->unique(['organization_id', 'user_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 8. Jobs
        |--------------------------------------------------------------------------
        */

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->cascadeOnDelete();

            $table->foreignId('posted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('description');

            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();

            $table->string('employment_type')->nullable();
            $table->string('workplace_type')->default('onsite');

            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->string('salary_period')->nullable();

            $table->boolean('salary_negotiable')->default(false);

            $table->unsignedInteger('vacancies')->default(1);

            $table->date('application_deadline')->nullable();

            $table->string('status')->default('draft');

            $table->unsignedInteger('views')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'application_deadline']);
            $table->index(['category_id', 'location_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 9. Job Applications
        |--------------------------------------------------------------------------
        */

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_id')
                ->constrained('jobs')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('cover_letter')->nullable();
            $table->string('resume')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('applied_at')->nullable();

            $table->timestamps();

            $table->unique(['job_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });


        /*
        |--------------------------------------------------------------------------
        | 10. Work Posts
        |--------------------------------------------------------------------------
        */

        Schema::create('work_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('posted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('organization_id')
                ->nullable()
                ->constrained('organizations')
                ->nullOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('description');

            $table->string('work_type')->nullable();
            $table->string('payment_type')->default('negotiable');

            $table->decimal('payment_amount', 12, 2)->nullable();

            $table->unsignedInteger('workers_needed')->default(1);

            $table->date('work_date')->nullable();
            $table->date('application_deadline')->nullable();

            $table->string('contact_phone', 20)->nullable();

            $table->string('status')->default('draft');

            $table->unsignedInteger('views')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'work_date']);
            $table->index(['category_id', 'location_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 11. Work Applications
        |--------------------------------------------------------------------------
        */

        Schema::create('work_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('work_post_id')
                ->constrained('work_posts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('message')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('applied_at')->nullable();

            $table->timestamps();

            $table->unique(['work_post_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('work_applications');
        Schema::dropIfExists('work_posts');

        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('jobs');

        Schema::dropIfExists('organization_users');
        Schema::dropIfExists('organizations');

        Schema::dropIfExists('categories');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('user_profiles');

        Schema::dropIfExists('locations');
        Schema::dropIfExists('roles');
    }
};
