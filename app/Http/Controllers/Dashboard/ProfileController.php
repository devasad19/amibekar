<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('profile.location');

        $locations = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        $profile = $user->profile;

        $fields = [
            $user->name,
            $user->email,
            $user->phone,
            $profile?->headline,
            $profile?->bio,
            $profile?->date_of_birth,
            $profile?->gender,
            $profile?->address,
            $profile?->location_id,
            $profile?->education,
            $profile?->experience_level,
            $profile?->website,
        ];

        $completed = collect($fields)
            ->filter(fn ($value) => filled($value))
            ->count();

        $percentage = (int) round(
            ($completed / count($fields)) * 100
        );

        return view('dashboard.profile.edit', compact(
            'user',
            'profile',
            'locations',
            'percentage'
        ));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:500'],

            'location_id' => [
                'nullable',
                'integer',
                Rule::exists('locations', 'id')
                    ->where('is_active', true),
            ],

            'education' => ['nullable', 'string', 'max:255'],

            'experience_level' => [
                'nullable',
                Rule::in([
                    'fresher',
                    'less_than_1_year',
                    '1_3_years',
                    '3_5_years',
                    '5_plus_years',
                ]),
            ],

            'skills' => ['nullable', 'array', 'max:30'],
            'skills.*' => ['required', 'string', 'max:100'],

            'website' => ['nullable', 'url', 'max:255'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        $profile = $user->profile;

        $photoPath = $profile?->photo;

if ($request->hasFile('photo')) {

    // Delete old photo
    if ($profile?->photo &&
        Storage::disk('public')->exists($profile->photo)) {

        Storage::disk('public')->delete($profile->photo);
    }

    // Store new photo
    $photoPath = $request->file('photo')
        ->store('profiles', 'public');

    $profileData['photo'] = $photoPath;
}

        $skills = array_values(array_filter(
            $validated['skills'] ?? [],
            fn ($skill) => filled($skill)
        ));

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'photo' => $photoPath,
                'headline' => $validated['headline'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
                'location_id' => $validated['location_id'] ?? null,
                'education' => $validated['education'] ?? null,
                'experience_level' => $validated['experience_level'] ?? null,
                'skills' => $skills,
                'website' => $validated['website'] ?? null,
            ]
        );

        return redirect()
            ->route('dashboard.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}
