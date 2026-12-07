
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

        Route::middleware('active.role:employer')
            ->prefix('employer')
            ->name('employer.')
            ->group(function () {

                Route::controller(EmployerJobController::class)
                    ->prefix('jobs')
                    ->name('jobs.')
                    ->group(function () {

                        Route::get('/', 'index')
                            ->name('index');

                        Route::get('/create', 'create')
                            ->name('create');

                        Route::post('/', 'store')
                            ->name('store');

                        Route::get('/{job}/edit', 'edit')
                            ->name('edit');

                        Route::put('/{job}', 'update')
                            ->name('update');

                        Route::delete('/{job}', 'destroy')
                            ->name('destroy');

                    });

            });




Route::middleware(['auth', 'active.role:job-seeker'])
    ->prefix('dashboard/job-seeker')
    ->name('job-seeker.')
    ->group(function () {

        // চাকরিপ্রার্থীর ড্যাশবোর্ড
        Route::get('/', [JobSeekerDashboardController::class, 'index'])
            ->name('index');

        // নিজের আবেদনসমূহ
        Route::get('/applications', [JobSeekerDashboardController::class, 'applications'])
            ->name('applications.index');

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



        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });
