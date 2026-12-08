<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\RoleProfile;
use Illuminate\Http\Request;

class JobSeekerCvController extends Controller
{
    private function getProfile()
    {
        $role = Role::where('slug', 'job-seeker')->firstOrFail();

        $profile = RoleProfile::where('user_id', auth()->id())
            ->where('role_id', $role->id)
            ->firstOrFail();

        return [$role, $profile];
    }

    // CV Builder Page
    
public function index()
{
    [$role, $roleProfile] = $this->getProfile();

    $user = auth()->user();
    $data = $roleProfile->data ?? [];

    // পুরোনো Education Data থাকলে নতুন repeater-এ দেখাবে
    $educationItems = $data['education'] ?? [];

    if (empty($educationItems) && (
        !empty($data['education_level']) ||
        !empty($data['institution']) ||
        !empty($data['field_of_study'])
    )) {
        $educationItems[] = [
            'degree' => $data['education_level'] ?? '',
            'subject' => $data['field_of_study'] ?? '',
            'institution' => $data['institution'] ?? '',
            'passing_year' => $data['passing_year'] ?? '',
            'result' => '',
            'start_year' => '',
        ];
    }

    // পুরোনো Experience Data থাকলে নতুন repeater-এ দেখাবে
    $experienceItems = $data['experiences'] ?? [];

    if (empty($experienceItems) && (
        !empty($data['experience_level']) ||
        !empty($data['experience_details'])
    )) {
        $experienceItems[] = [
            'company' => '',
            'designation' => '',
            'employment_type' => '',
            'start_date' => '',
            'end_date' => '',
            'currently_working' => false,
            'description' => $data['experience_details'] ?? '',
        ];
    }

    return view('dashboard.job-seeker.cv-builder.index', compact(
        'user',
        'role',
        'roleProfile',
        'data',
        'educationItems',
        'experienceItems'
    ));
}


public function update(Request $request)
{
    [$role, $roleProfile] = $this->getProfile();



$request->session()->put(
    'cv_active_tab',
    $request->input('active_tab', 'personal')
);



    $validated = $request->validate([

        // Personal Information
        'cv_phone' => ['nullable', 'string', 'max:30'],
        'cv_address' => ['nullable', 'string', 'max:500'],
        'professional_title' => ['nullable', 'string', 'max:255'],
        'date_of_birth' => ['nullable', 'date'],
        'nationality' => ['nullable', 'string', 'max:100'],
        'career_summary' => ['nullable', 'string', 'max:5000'],
        'personal_statement' => ['nullable', 'string', 'max:5000'],
        'career_objective' => ['nullable', 'string', 'max:3000'],

        // Academic Education
        'education' => ['nullable', 'array'],
        'education.*.degree' => ['nullable', 'string', 'max:255'],
        'education.*.subject' => ['nullable', 'string', 'max:255'],
        'education.*.institution' => ['nullable', 'string', 'max:255'],
        'education.*.result' => ['nullable', 'string', 'max:100'],
        'education.*.passing_year' => ['nullable', 'digits:4'],
        'education.*.start_year' => ['nullable', 'digits:4'],

        // Job Experience
        'experiences' => ['nullable', 'array'],
        'experiences.*.company' => ['nullable', 'string', 'max:255'],
        'experiences.*.designation' => ['nullable', 'string', 'max:255'],
        'experiences.*.employment_type' => ['nullable', 'string', 'max:100'],
        'experiences.*.start_date' => ['nullable', 'date'],
        'experiences.*.end_date' => ['nullable', 'date'],
        'experiences.*.currently_working' => ['nullable', 'boolean'],
        'experiences.*.description' => ['nullable', 'string', 'max:5000'],

        // Skills
        'skills' => ['nullable', 'string', 'max:5000'],

        // Professional Certifications
        'certifications' => ['nullable', 'array'],
        'certifications.*.name' => ['nullable', 'string', 'max:255'],
        'certifications.*.organization' => ['nullable', 'string', 'max:255'],
        'certifications.*.issue_date' => ['nullable', 'date'],
        'certifications.*.credential_id' => ['nullable', 'string', 'max:255'],

        // Special Qualifications
        'special_qualifications' => ['nullable', 'array'],
        'special_qualifications.*.title' => ['nullable', 'string', 'max:255'],
        'special_qualifications.*.description' => ['nullable', 'string', 'max:3000'],

        // Training
        'trainings' => ['nullable', 'array'],
        'trainings.*.name' => ['nullable', 'string', 'max:255'],
        'trainings.*.organization' => ['nullable', 'string', 'max:255'],
        'trainings.*.duration' => ['nullable', 'string', 'max:100'],
        'trainings.*.year' => ['nullable', 'digits:4'],

        // Online Profiles
        'portfolio_url' => ['nullable', 'url', 'max:255'],
        'linkedin_url' => ['nullable', 'url', 'max:255'],

        // Privacy
        'cv_visibility' => ['required', 'in:private,public'],
    ]);

    // Existing data preserve করে update
    $data = array_merge(
        $roleProfile->data ?? [],
        $validated
    );

    // Repeater সম্পূর্ণ মুছে ফেললেও সেটি Empty Array হিসেবে Save হবে
    $repeaters = [
        'education' => 'education_present',
        'experiences' => 'experiences_present',
        'certifications' => 'certifications_present',
        'special_qualifications' => 'special_qualifications_present',
        'trainings' => 'trainings_present',
    ];

    foreach ($repeaters as $key => $marker) {
        if ($request->boolean($marker)) {
            $data[$key] = $validated[$key] ?? [];
        }
    }

$request->session()->forget('cv_active_tab');

$data['cv_status'] = $data['cv_status'] ?? 'draft';

    $roleProfile->update([
        'data' => $data,
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'খসড়া স্বয়ংক্রিয়ভাবে সংরক্ষিত হয়েছে।',
            'saved_at' => now()->format('h:i:s A'),
        ]);
    }

        // Save CV Draft
        $roleProfile->update([
            'data' => $data,
        ]);

        // Auto Save হলে JSON response
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'খসড়া সংরক্ষণ হয়েছে।',
                'saved_at' => now()->format('h:i:s A'),
            ]);
        }

$currentTab = $request->input('active_tab', 'personal');

$tabs = [
    'personal',
    'education',
    'experience',
    'skills',
    'additional',
    'privacy',
];

if (!in_array($currentTab, $tabs, true)) {
    $currentTab = 'personal';
}

$request->session()->put('cv_active_tab', $currentTab);


// Manual Save সফল হলে পরবর্তী Tab
$currentIndex = array_search($currentTab, $tabs, true);

$nextTab = $tabs[min($currentIndex + 1, count($tabs) - 1)];

$request->session()->forget('cv_active_tab');

return redirect()
    ->route('dashboard.job-seeker.cv-builder.index', [
        'tab' => $nextTab,
    ])
    ->with('success', 'আপনার তথ্য সফলভাবে সংরক্ষিত হয়েছে।');


}


    // CV Preview / Print
    public function print()
    {
        [$role, $roleProfile] = $this->getProfile();

        $user = auth()->user();
        $data = $roleProfile->data ?? [];

        return view('dashboard.job-seeker.cv-builder.print', compact(
            'user',
            'data'
        ));
    }
}
