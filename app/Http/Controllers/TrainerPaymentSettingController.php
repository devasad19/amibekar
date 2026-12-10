<?php

namespace App\Http\Controllers;

use App\Models\TrainerPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TrainerPaymentSettingController extends Controller
{
    private array $methods = [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
        'rocket' => 'Rocket',
    ];

    public function edit()
    {
        $methods = auth()->user()
            ->trainerPaymentMethods()
            ->get()
            ->keyBy('method');

        return view(
            'dashboard.trainer.payment-settings',
            compact('methods')
        );
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'methods' => ['required', 'array'],

            'methods.bkash.account_number' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^(?:\+?88)?01[3-9]\d{8}$/',
            ],
            'methods.bkash.account_type' => [
                'required_with:methods.bkash.account_number',
                Rule::in(['personal', 'merchant']),
            ],

            'methods.nagad.account_number' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^(?:\+?88)?01[3-9]\d{8}$/',
            ],
            'methods.nagad.account_type' => [
                'required_with:methods.nagad.account_number',
                Rule::in(['personal', 'merchant']),
            ],

            'methods.rocket.account_number' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^(?:\+?88)?01[3-9]\d{8}$/',
            ],
            'methods.rocket.account_type' => [
                'required_with:methods.rocket.account_number',
                Rule::in(['personal', 'merchant']),
            ],
        ], [
            'methods.*.account_number.regex' =>
                'সঠিক বাংলাদেশি মোবাইল নম্বর দিন।',

            'methods.*.account_type.required_with' =>
                'অ্যাকাউন্টের ধরন নির্বাচন করুন।',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user) {
            foreach ($this->methods as $key => $name) {
                $data = $validated['methods'][$key] ?? [];

                $number = trim($data['account_number'] ?? '');

                // নম্বর খালি থাকলে মাধ্যমটি সরিয়ে দেওয়া হবে
                if ($number === '') {
                    $user->trainerPaymentMethods()
                        ->where('method', $key)
                        ->delete();

                    continue;
                }

                $user->trainerPaymentMethods()->updateOrCreate(
                    ['method' => $key],
                    [
                        'account_number' => $number,
                        'account_type' => $data['account_type'],
                        'is_active' => true,
                    ]
                );
            }
        });

        return redirect()
            ->route('dashboard.trainer.payment-settings.edit')
            ->with('success', 'পেমেন্ট সেটিংস সফলভাবে সংরক্ষণ করা হয়েছে।');
    }
}
