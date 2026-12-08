
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\RoleManagementController;
use App\Http\Controllers\Dashboard\ModuleController;
use App\Http\Controllers\Dashboard\JobSeekerDashboardController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\JobController;
use App\Http\Controllers\Portal\WorkController;
use App\Http\Controllers\Dashboard\JobSeekerCvController;
use App\Http\Controllers\Employer\EmployerJobController;
use App\Http\Controllers\EmployerJobApplicationController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LocalWorkController;
use App\Http\Controllers\LocalWorkApplicationController;




/*
|--------------------------------------------------------------------------
| Public Portal Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// Public Jobs
Route::prefix('jobs')
    ->name('jobs.')
    ->group(function () {

        Route::get('/', [JobController::class, 'index'])
            ->name('index');

        Route::get('/{slug}', [JobController::class, 'show'])
            ->name('show');

    });


// Local Works
Route::prefix('local-works')
    ->name('works.')
    ->group(function () {

        Route::get('/', [WorkController::class, 'index'])
            ->name('index');

        Route::get('/{slug}', [WorkController::class, 'show'])
            ->name('show');

    });



/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');


    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});



/*
|--------------------------------------------------------------------------
| Authenticated Dashboard Routes
|--------------------------------------------------------------------------
*/



Route::middleware('auth')->group(function () {

    Route::get('/jobs/{job:slug}/apply', [
        JobApplicationController::class,
        'create'
    ])->name('jobs.apply.create');

    Route::post('/jobs/{job:slug}/apply', [
        JobApplicationController::class,
        'store'
    ])->name('jobs.apply.store');

});


Route::middleware(['auth'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {



    
        /*
        |--------------------------------------------------------------------------
        | Main Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [DashboardController::class, 'index'])
            ->name('index');


        /*
        |--------------------------------------------------------------------------
        | Account Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');



        /*
        |--------------------------------------------------------------------------
        | Role Management
        |--------------------------------------------------------------------------
        */

        Route::prefix('roles')
            ->name('roles.')
            ->group(function () {

                Route::get('/', [RoleManagementController::class, 'index'])
                    ->name('index');

                Route::post('/{role}/activate', [RoleManagementController::class, 'activate'])
                    ->name('activate');

                Route::delete('/{role}/deactivate', [RoleManagementController::class, 'deactivate'])
                    ->name('deactivate');

                Route::get('/{role:slug}/setup', [RoleManagementController::class, 'setup'])
                    ->name('setup');

                Route::post('/{role:slug}/setup', [RoleManagementController::class, 'store'])
                    ->name('store');

            });

        Route::post('/switch-role', [RoleManagementController::class, 'switch'])
            ->name('roles.switch');


        // Role Dashboard
        Route::get('/role/{role:slug}', [RoleManagementController::class, 'show'])
            ->name('roles.show');



        /*
        |--------------------------------------------------------------------------
        | Dynamic Modules
        |--------------------------------------------------------------------------
        */

        Route::get('/modules/{module:slug}', [ModuleController::class, 'show'])
            ->name('modules.show');



        /*
        |--------------------------------------------------------------------------
        | Employer Dashboard Routes
        |--------------------------------------------------------------------------
        */


/*
|--------------------------------------------------------------------------
| Employer Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware('active.role:employer')
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {


    Route::get('/applicants', [
    EmployerJobApplicationController::class,
    'allIndex'
])->name('applicants.index');
        /*
        |--------------------------------------------------------------------------
        | Job Management
        |--------------------------------------------------------------------------
        */

        Route::controller(EmployerJobController::class)
            ->prefix('jobs')
            ->name('jobs.')
            ->group(function () {

                // Job List
                Route::get('/', 'index')
                    ->name('index');

                // Create Job
                Route::get('/create', 'create')
                    ->name('create');

                // Store Job
                Route::post('/', 'store')
                    ->name('store');

                // Edit Job
                Route::get('/{job}/edit', 'edit')
                    ->name('edit');

                // Update Job
                Route::put('/{job}', 'update')
                    ->name('update');

                // Delete Job
                Route::delete('/{job}', 'destroy')
                    ->name('destroy');


                /*
                |--------------------------------------------------------------------------
                | Job Applicants
                |--------------------------------------------------------------------------
                */

                // Applicants List
                Route::get('/{job}/applicants', [
                    EmployerJobApplicationController::class,
                    'index'
                ])->name('applicants.index');

                // Applicant Details
                Route::get('/{job}/applicants/{application}', [
                    EmployerJobApplicationController::class,
                    'show'
                ])->name('applicants.show');

                // Update Applicant Status
                Route::patch('/{job}/applicants/{application}/status', [
                    EmployerJobApplicationController::class,
                    'updateStatus'
                ])->name('applicants.status');

                // Download Applicant Resume
                Route::get('/{job}/applicants/{application}/resume', [
                    EmployerJobApplicationController::class,
                    'downloadResume'
                ])->name('applicants.resume');

            });

    });

        


Route::middleware('active.role:job-seeker')
    ->prefix('job-seeker')
    ->name('job-seeker.')
    ->group(function () {

        Route::get('/', [JobSeekerDashboardController::class, 'index'])
            ->name('index');

        Route::get('/applications', [
            JobApplicationController::class,
            'index'
        ])->name('applications.index');

        Route::get('/applications/{application}', [
            JobApplicationController::class,
            'show'
        ])->name('applications.show');

        Route::delete('/applications/{application}', [
            JobApplicationController::class,
            'destroy'
        ])->name('applications.destroy');

    });



Route::middleware(['active.role:job-seeker'])
    ->prefix('job-seeker/cv-builder')
    ->name('job-seeker.cv-builder.')
    ->group(function () {

        Route::get('/', [JobSeekerCvController::class, 'index'])
            ->name('index');

        Route::put('/', [JobSeekerCvController::class, 'update'])
            ->name('update');

        Route::get('/print', [JobSeekerCvController::class, 'print'])
            ->name('print');

    });





// Local Worker Routes
Route::middleware(['auth', 'active.role:worker'])
    ->prefix('local-work')
    ->name('worker.')
    ->group(function () {

        // Dashboard
        Route::get('/', [LocalWorkController::class, 'dashboard'])
            ->name('index');

        // কাজ খুঁজুন
        Route::get('/find', [LocalWorkController::class, 'index'])
            ->name('works.index');

        Route::get('/find/{work}', [LocalWorkController::class, 'show'])
            ->name('works.show');

        // নতুন কাজ পোস্ট
        Route::get('/post', [LocalWorkController::class, 'create'])
            ->name('works.create');

        Route::post('/post', [LocalWorkController::class, 'store'])
            ->name('works.store');

        // আমার পোস্ট করা কাজ
        Route::get('/my-posts', [LocalWorkController::class, 'myWorks'])
            ->name('my-works.index');

        Route::get('/my-posts/{work}/edit', [LocalWorkController::class, 'edit'])
            ->name('my-works.edit');

        Route::put('/my-posts/{work}', [LocalWorkController::class, 'update'])
            ->name('my-works.update');

        Route::delete('/my-posts/{work}', [LocalWorkController::class, 'destroy'])
            ->name('my-works.destroy');

        // কাজের আবেদন
        Route::post('/find/{work}/apply', [LocalWorkApplicationController::class, 'store'])
            ->name('applications.store');

        Route::get('/my-applications', [LocalWorkApplicationController::class, 'index'])
            ->name('applications.index');

        Route::delete('/my-applications/{application}', [LocalWorkApplicationController::class, 'destroy'])
            ->name('applications.destroy');

        // আমার পোস্টে আসা আবেদন
        Route::get('/my-posts/{work}/applicants', [LocalWorkApplicationController::class, 'applicants'])
            ->name('applicants.index');

        Route::patch('/my-posts/{work}/applicants/{application}/status', [LocalWorkApplicationController::class, 'updateStatus'])
            ->name('applicants.status');

    });




        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });
