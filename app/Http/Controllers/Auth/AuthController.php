<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Registration Page
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | Registration Process
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $allowedRoles = [
            'job-seeker',
            'worker',
            'employer',
            'entrepreneur',
            'investor',
            'learner',
            'trainer',
        ];

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'nullable',
                'required_without:phone',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'phone' => [
                'nullable',
                'required_without:email',
                'string',
                'max:20',
                'unique:users,phone',
            ],

            'role' => [
                'required',
                Rule::in($allowedRoles),
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers(),
            ],
        ], [
            'email.required_without' =>
                'ইমেইল অথবা মোবাইল নম্বর যেকোনো একটি দিতে হবে।',

            'phone.required_without' =>
                'মোবাইল নম্বর অথবা ইমেইল যেকোনো একটি দিতে হবে।',

            'email.unique' =>
                'এই ইমেইল দিয়ে ইতিমধ্যে অ্যাকাউন্ট তৈরি হয়েছে।',

            'phone.unique' =>
                'এই মোবাইল নম্বর দিয়ে ইতিমধ্যে অ্যাকাউন্ট তৈরি হয়েছে।',

            'role.required' =>
                'আপনার অ্যাকাউন্টের ধরন নির্বাচন করুন।',

            'password.confirmed' =>
                'পাসওয়ার্ড দুটি মিলছে না।',
        ]);

        $user = DB::transaction(function () use ($validated) {

            $role = Role::where('slug', $validated['role'])
                ->where('is_active', true)
                ->firstOrFail();

            $user = User::create([
                'name' => $validated['name'],

                'email' => !empty($validated['email'])
                    ? strtolower(trim($validated['email']))
                    : null,

                'phone' => $validated['phone'] ?? null,

                'password' => Hash::make(
                    $validated['password']
                ),
            ]);

            // Create empty profile
            UserProfile::create([
                'user_id' => $user->id,
            ]);

            // Assign initial role
            $user->roles()->attach($role->id, [
                'status' => 'active',
                'activated_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.index')
            ->with('success', 'আপনার অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে।');
    }

    /*
    |--------------------------------------------------------------------------
    | Login Page
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Login Process
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
            ],
        ]);

        $login = trim($validated['login']);

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'phone';

        $value = $field === 'email'
            ? strtolower($login)
            : $login;

        $credentials = [
            $field => $value,
            'password' => $validated['password'],
        ];

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'login' => 'মোবাইল/ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
            ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard.index'))
            ->with('success', 'স্বাগতম! আপনি সফলভাবে Login করেছেন।');
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'আপনি সফলভাবে Logout করেছেন।');
    }
}
