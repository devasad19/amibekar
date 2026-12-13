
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
use App\Http\Controllers\TrainerDashboardController;
use App\Http\Controllers\TrainerCourseController;
use App\Http\Controllers\TrainerStudentController;
use App\Http\Controllers\TrainerPaymentSettingController;
use App\Http\Controllers\Dashboard\Learner\LearnerDashboardController;
use App\Http\Controllers\Dashboard\Learner\LearnerCourseController;
use App\Http\Controllers\Dashboard\Learner\LearnerLearningController;
use App\Http\Controllers\Dashboard\Trainer\TrainerPaymentController;
use App\Http\Controllers\Dashboard\EntrepreneurDashboardController;
use App\Http\Controllers\Dashboard\EntrepreneurProductController;
use App\Http\Controllers\Dashboard\EntrepreneurBusinessProfileController;
use App\Http\Controllers\Dashboard\EntrepreneurBusinessOpportunityController;
use App\Http\Controllers\Dashboard\EntrepreneurBusinessPartnershipController;
use App\Http\Controllers\Portal\BusinessPostPortalController;
use App\Http\Controllers\Portal\BusinessApplicationController;
use App\Http\Controllers\Dashboard\EntrepreneurBusinessApplicationController;
use App\Http\Controllers\Dashboard\MyApplicationController;
use App\Http\Controllers\Dashboard\BusinessApplicationContactController;
use App\Http\Controllers\Dashboard\InvestorController;
use App\Http\Controllers\Portal\InvestmentPortalController;
use App\Http\Controllers\Dashboard\SeekingInvestmentController;
use App\Http\Controllers\Investor\InvestmentApplicationController;


/*
|--------------------------------------------------------------------------
| Public Portal Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ব্যবসার সুযোগ
Route::get('/business-opportunities', [
    BusinessPostPortalController::class,
    'opportunities'
])->name('opportunities.index');

Route::get('/business-opportunities/{businessPost:slug}', [
    BusinessPostPortalController::class,
    'showOpportunity'
])->name('opportunities.show');

// ব্যবসায়িক সহযোগিতা
Route::get('/business-partnerships', [
    BusinessPostPortalController::class,
    'partnerships'
])->name('partnerships.index');

Route::get('/business-partnerships/{businessPost:slug}', [
    BusinessPostPortalController::class,
    'showPartnership'
])->name('partnerships.show');

// আবেদন: শুধু Login করা ব্যবহারকারী
Route::middleware('auth')->group(function () {
    Route::post('/business-posts/{businessPost}/apply', [
        BusinessApplicationController::class,
        'store'
    ])->name('business-posts.apply');
});

 


Route::prefix('investments')->name('investments.')->group(function () {

    // বিনিয়োগকারীদের প্রকাশিত অফার
    Route::get('/offers', [InvestmentPortalController::class, 'offers'])
        ->name('offers.index');

    Route::get('/offers/{slug}', [InvestmentPortalController::class, 'showOffer'])
        ->name('offers.show');

    // উদ্যোক্তাদের প্রকাশিত বিনিয়োগের আবেদন
    Route::get('/requests', [InvestmentPortalController::class, 'requests'])
        ->name('requests.index');


// আলাদা প্রস্তাব Form দেখানো
Route::get('/requests/{slug}/proposal', [
    InvestmentPortalController::class,
    'createRequestProposal'
])->middleware('auth')->name('requests.proposals.create');

// Investor-এর প্রস্তাব Submit
Route::post('/requests/{slug}/proposal', [
    InvestmentPortalController::class,
    'sendOfferToRequest'
])->middleware('auth')->name('requests.proposals.store');



    Route::get('/requests/{slug}', [InvestmentPortalController::class, 'showRequest'])
        ->name('requests.show');

// Investor Offer-এ উদ্যোক্তার আবেদন ফর্ম
Route::get('/offers/{slug}/apply',
    [InvestmentPortalController::class, 'createOfferApplication'])
    ->middleware('auth')
    ->name('offers.apply');

// আবেদন Submit
Route::post('/offers/{slug}/apply',
    [InvestmentPortalController::class, 'applyToOffer'])
    ->middleware('auth')
    ->name('offers.proposals.store');
 
});
// routes/web.php



Route::prefix('dashboard/investor')
    ->name('dashboard.investor.')
    ->middleware('auth')
    ->group(function () {

        // একটি অফারের সব আবেদনকারী
        Route::get('/investment-offers/{offer}/applications', [
            InvestmentApplicationController::class,
            'index'
        ])->name('investment-offers.applications.index');

        // একজন আবেদনকারীর বিস্তারিত
        Route::get('/investment-offers/{offer}/applications/{application}', [
            InvestmentApplicationController::class,
            'show'
        ])->name('investment-offers.applications.show');

        // আবেদন Review / Shortlist / Approve / Reject
        Route::patch('/investment-offers/{offer}/applications/{application}/status', [
            InvestmentApplicationController::class,
            'updateStatus'
        ])->name('investment-offers.applications.status');

        



    });




Route::middleware('auth')->group(function () {

    Route::get('/offers/{slug}/apply', [
        InvestmentPortalController::class,
        'createOfferApplication'
    ])->name('offers.apply');

    Route::post('/offers/{slug}/apply', [
        InvestmentPortalController::class,
        'applyToOffer'
    ])->name('offers.proposals.store');

    Route::post('/requests/{slug}/proposals', [
        InvestmentPortalController::class,
        'sendOfferToRequest'
    ])->name('requests.proposals.store');

});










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



Route::get(
    '/business-applications/{businessApplication}/contact',
    [BusinessApplicationContactController::class, 'show']
)->name('business-applications.contact');


    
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


            
 
Route::prefix('seeking-investment')
    ->name('seeking-investment.')
    ->group(function () {


    Route::get('/requests/create', [SeekingInvestmentController::class, 'createRequest'])
        ->middleware('auth')
        ->name('requests.create');

    Route::post('/requests', [SeekingInvestmentController::class, 'storeRequest'])
        ->middleware('auth')
        ->name('requests.store');


        // নিজের প্রকাশিত বিনিয়োগের আবেদন
// নিজের প্রকাশিত বিনিয়োগের আবেদন
Route::get('/requests', [
    SeekingInvestmentController::class,
    'myApplications'
])->name('requests.index');

Route::get('/my-applications/{investmentRequest}', [
    SeekingInvestmentController::class,
    'showMyApplication'
])->name('my-applications.show');

        Route::get('/requests/{investmentRequest}', [
            SeekingInvestmentController::class,
            'showMyApplication'
        ])->name('requests.show');


        // নিজের প্রকাশিত আবেদনের বিপরীতে পাওয়া প্রস্তাব
        Route::get('/proposals', [
            SeekingInvestmentController::class,
            'receivedProposals'
        ])->name('proposals.index');

        Route::get('/proposals/{proposal}', [
            SeekingInvestmentController::class,
            'showProposal'
        ])->name('proposals.show');

        Route::patch('/proposals/{proposal}/status', [
            SeekingInvestmentController::class,
            'updateProposalStatus'
        ])->name('proposals.status');


        // অন্য Investor-এর Offer-এ নিজের পাঠানো আবেদন
        Route::get('/applications', [
            SeekingInvestmentController::class,
            'applications'
        ])->name('applications.index');







    });







// Investor Routes
Route::prefix('investor')
    ->name('investor.')
    ->group(function () {

        // Investor Dashboard
        Route::get('/', [InvestorController::class, 'index'])
            ->name('dashboard');

        // Investment Offers
        Route::get('/investment-offers', [InvestorController::class, 'offers'])
            ->name('investment-offers.index');

        Route::get('/investment-offers/create', [InvestorController::class, 'createOffer'])
            ->name('investment-offers.create');

        Route::post('/investment-offers', [InvestorController::class, 'storeOffer'])
            ->name('investment-offers.store');

        Route::get('/investment-offers/{investmentOffer}/edit', [InvestorController::class, 'editOffer'])
            ->name('investment-offers.edit');

        Route::put('/investment-offers/{investmentOffer}', [InvestorController::class, 'updateOffer'])
            ->name('investment-offers.update');

        Route::delete('/investment-offers/{investmentOffer}', [InvestorController::class, 'destroyOffer'])
            ->name('investment-offers.destroy');


        // Received Investment Proposals
        Route::get('/received-investment-proposals', [InvestorController::class, 'receivedProposals'])
            ->name('received-investment-proposals.index');

        Route::get('/received-investment-proposals/{investmentProposal}', [InvestorController::class, 'showProposal'])
            ->name('received-investment-proposals.show');

        Route::patch('/received-investment-proposals/{investmentProposal}/status', [InvestorController::class, 'updateProposalStatus'])
            ->name('received-investment-proposals.status');


        // My Investment Offers
        Route::get('/my-investment-offers', [InvestorController::class, 'myInvestmentOffers'])
            ->name('my-investment-offers.index');

        Route::get('/my-investment-offers/{investmentProposal}', [InvestorController::class, 'showMyInvestmentOffer'])
            ->name('my-investment-offers.show');

        Route::delete('/my-investment-offers/{investmentProposal}', [InvestorController::class, 'withdrawInvestmentOffer'])
            ->name('my-investment-offers.withdraw');

    });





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



Route::middleware(['active.role:trainer'])
    ->prefix('trainer')
    ->name('trainer.')
    ->group(function () {

        // Trainer Dashboard
        Route::get('/', [TrainerDashboardController::class, 'index'])
            ->name('index');

        // Course Management
        Route::prefix('courses')->name('courses.')->group(function () {

            Route::get('/', [TrainerCourseController::class, 'index'])
                ->name('index');

            Route::get('/create', [TrainerCourseController::class, 'create'])
                ->name('create');

            Route::post('/', [TrainerCourseController::class, 'store'])
                ->name('store');

            Route::get('/{course}/edit', [TrainerCourseController::class, 'edit'])
                ->name('edit');

            Route::put('/{course}', [TrainerCourseController::class, 'update'])
                ->name('update');

            Route::delete('/{course}', [TrainerCourseController::class, 'destroy'])
                ->name('destroy');
        });

        // Student Management
        Route::get('/students', [TrainerStudentController::class, 'index'])
            ->name('students.index');

        Route::get('/students/{enrollment}', [TrainerStudentController::class, 'show'])
            ->name('students.show');

        Route::patch('/students/{enrollment}/status', [TrainerStudentController::class, 'updateStatus'])
            ->name('students.status');


Route::get('/payment-settings', [
    TrainerPaymentSettingController::class,
    'edit'
])->name('payment-settings.edit');

Route::put('/payment-settings', [
    TrainerPaymentSettingController::class,
    'update'
])->name('payment-settings.update');

Route::prefix('payments')->name('payments.')->group(function () {
    Route::get('/', [TrainerPaymentController::class, 'index'])
        ->name('index');

    Route::patch('/{payment}/approve', [TrainerPaymentController::class, 'approve'])
        ->name('approve');

    Route::patch('/{payment}/reject', [TrainerPaymentController::class, 'reject'])
        ->name('reject');
});




    });




Route::middleware(['active.role:learner'])
    ->prefix('learner')
    ->name('learner.')
    ->group(function () {

        // Learner Dashboard
        Route::get('/', [LearnerDashboardController::class, 'index'])
            ->name('index');

        // Available Courses
        Route::get('/courses', [LearnerCourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/{course}', [LearnerCourseController::class, 'show'])
            ->name('courses.show');

        Route::post('/courses/{course}/enroll', [LearnerCourseController::class, 'enroll'])
            ->name('courses.enroll');

        // My Learning
        Route::get('/my-learning', [LearnerLearningController::class, 'index'])
            ->name('learning.index');

        Route::get('/my-learning/{course}', [LearnerLearningController::class, 'show'])
            ->name('learning.show');

        Route::patch(
    '/my-learning/{course}/lessons/{lesson}/complete',
    [LearnerLearningController::class, 'completeLesson']
)->name('learning.lessons.complete');

        // Certificates
        Route::get('/certificates', [LearnerLearningController::class, 'certificates'])
            ->name('certificates.index');


        Route::post(
            '/courses/{course}/payment',
            [LearnerCourseController::class, 'submitPayment']
        )->name('courses.payment.store');



    });


/*
|--------------------------------------------------------------------------
| Entrepreneur Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['active.role:entrepreneur'])
    ->prefix('entrepreneur')
    ->name('entrepreneur.')
    ->group(function () {


Route::get('/my-applications', [MyApplicationController::class, 'index'])
    ->name('my-applications.index');



        Route::get('/business-profile', [
            EntrepreneurBusinessProfileController::class,
            'edit'
        ])->name('business-profile.edit');


        Route::put('/business-profile', [
            EntrepreneurBusinessProfileController::class,
            'update'
        ])->name('business-profile.update');



            // Products & Services
            Route::prefix('products')->name('products.')->group(function () {

                Route::get('/', [
                    EntrepreneurProductController::class,
                    'index'
                ])->name('index');

                Route::get('/create', [
                    EntrepreneurProductController::class,
                    'create'
                ])->name('create');

                Route::post('/', [
                    EntrepreneurProductController::class,
                    'store'
                ])->name('store');

                Route::get('/{product}/edit', [
                    EntrepreneurProductController::class,
                    'edit'
                ])->name('edit');

                Route::put('/{product}', [
                    EntrepreneurProductController::class,
                    'update'
                ])->name('update');

                Route::patch('/{product}/status', [
                    EntrepreneurProductController::class,
                    'updateStatus'
                ])->name('status');

                Route::delete('/{product}', [
                    EntrepreneurProductController::class,
                    'destroy'
                ])->name('destroy');

            });



    

            Route::prefix('opportunities')
                ->name('opportunities.')
                ->group(function () {

                    Route::get('/', [
                        EntrepreneurBusinessOpportunityController::class,
                        'index'
                    ])->name('index');

                    Route::get('/create', [
                        EntrepreneurBusinessOpportunityController::class,
                        'create'
                    ])->name('create');

                    Route::post('/', [
                        EntrepreneurBusinessOpportunityController::class,
                        'store'
                    ])->name('store');

                    Route::get('/{businessPost}/edit', [
                        EntrepreneurBusinessOpportunityController::class,
                        'edit'
                    ])->name('edit');

                    Route::put('/{businessPost}', [
                        EntrepreneurBusinessOpportunityController::class,
                        'update'
                    ])->name('update');

                    Route::patch('/{businessPost}/status', [
                        EntrepreneurBusinessOpportunityController::class,
                        'updateStatus'
                    ])->name('status');

                    Route::delete('/{businessPost}', [
                        EntrepreneurBusinessOpportunityController::class,
                        'destroy'
                    ])->name('destroy');
                });
       


Route::prefix('partnerships')->name('partnerships.')->group(function () {

    Route::get('/', [
        EntrepreneurBusinessPartnershipController::class,
        'index'
    ])->name('index');

    Route::get('/create', [
        EntrepreneurBusinessPartnershipController::class,
        'create'
    ])->name('create');

    Route::post('/', [
        EntrepreneurBusinessPartnershipController::class,
        'store'
    ])->name('store');

    Route::get('/{businessPost}/edit', [
        EntrepreneurBusinessPartnershipController::class,
        'edit'
    ])->name('edit');

    Route::put('/{businessPost}', [
        EntrepreneurBusinessPartnershipController::class,
        'update'
    ])->name('update');

    Route::patch('/{businessPost}/status', [
        EntrepreneurBusinessPartnershipController::class,
        'updateStatus'
    ])->name('status');

    Route::delete('/{businessPost}', [
        EntrepreneurBusinessPartnershipController::class,
        'destroy'
    ])->name('destroy');

});

// Business Applications
Route::prefix('applications')->name('applications.')->group(function () {

    // সব পোস্টের আবেদন
    Route::get('/', [
        EntrepreneurBusinessApplicationController::class,
        'index'
    ])->name('index');

    // আবেদনকারীর বিস্তারিত
    Route::get('/{application}', [
        EntrepreneurBusinessApplicationController::class,
        'show'
    ])->name('show');

    // আবেদন গ্রহণ / বাতিল / Shortlist
    Route::patch('/{application}/status', [
        EntrepreneurBusinessApplicationController::class,
        'updateStatus'
    ])->name('status');

});














// নির্দিষ্ট ব্যবসার সুযোগ / সহযোগিতার আবেদন
Route::get('/posts/{businessPost}/applications', [
    EntrepreneurBusinessApplicationController::class,
    'postIndex'
])->name('posts.applications.index');

    });

        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });
