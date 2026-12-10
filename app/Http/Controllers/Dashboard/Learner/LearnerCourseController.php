<?php

namespace App\Http\Controllers\Dashboard\Learner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CoursePayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class LearnerCourseController extends Controller
{
    /**
     * প্রকাশিত কোর্সের তালিকা
     */
    public function index(Request $request)
    {
        $query = Course::with(['category', 'trainer'])
            ->where('status', 'published');

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Course level filter
        if ($request->filled('level')) {
            $query->where('course_level', $request->level);
        }

        $courses = $query
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('type', 'training')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('dashboard.learner.courses.index', compact(
            'courses',
            'categories'
        ));
    }

    /**
     * কোর্সের বিস্তারিত
     */
public function show(Course $course)
{
    abort_unless($course->status === 'published', 404);

    $course->load([
        'trainer.trainerPaymentMethods' => function ($query) {
            $query->where('is_active', true)
                ->orderBy('method');
        },
        'category',
        'sections.lessons',
    ]);

    $enrollment = CourseEnrollment::with([
            'payments' => fn ($query) => $query->latest(),
        ])
        ->where('course_id', $course->id)
        ->where('user_id', auth()->id())
        ->first();

    return view(
        'dashboard.learner.courses.show',
        compact('course', 'enrollment')
    );
}

    /**
     * ফ্রি কোর্সে ভর্তি
     */
    public function enroll(Course $course)
    {
        abort_unless($course->status === 'published', 404);

        // নিজের তৈরি কোর্সে নিজে ভর্তি হওয়া যাবে না।
        abort_if($course->trainer_id == Auth::id(), 403);

        $existingEnrollment = CourseEnrollment::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingEnrollment) {
            if ($existingEnrollment->status === 'active') {
                return redirect()
                    ->route('dashboard.learner.learning.show', $course)
                    ->with('success', 'আপনি ইতোমধ্যে এই কোর্সে ভর্তি হয়েছেন।');
            }

            return back()->with(
                'error',
                'এই কোর্সে আপনার ভর্তি বর্তমানে স্থগিত রয়েছে। প্রশিক্ষকের সঙ্গে যোগাযোগ করুন।'
            );
        }

        // Discount price থাকলে সেটি, অন্যথায় মূল মূল্য।
        $effectivePrice = $course->discount_price ?? $course->price;

        // Payment gateway এখনো তৈরি হয়নি।
        if ((float) $effectivePrice > 0) {
            return back()->with(
                'error',
                'এই কোর্সটি পেইড। অনলাইন পেমেন্ট ব্যবস্থা চালু হলে ভর্তি হতে পারবেন।'
            );
        }

        CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => Auth::id(),
            'status' => 'active',
            'payment_status' => 'free',
            'paid_amount' => 0,
            'enrolled_at' => now(),
        ]);

        return redirect()
            ->route('dashboard.learner.learning.show', $course)
            ->with('success', 'আলহামদুলিল্লাহ! আপনি সফলভাবে কোর্সে ভর্তি হয়েছেন।');
    }



public function submitPayment(Request $request, Course $course)
{
    abort_unless($course->status === 'published', 404);

    $user = auth()->user();

    $payableAmount = max(
        0,
        (float) $course->price - (float) ($course->discount_price ?? 0)
    );

    $initialAmount = (float) $course->initial_payment_amount;

    if ($payableAmount <= 0) {
        return back()->with('error', 'এই কোর্সটি বিনামূল্যে।');
    }

    if ($initialAmount <= 0 || $initialAmount > $payableAmount) {
        return back()->with('error', 'কোর্সের প্রাথমিক জমার পরিমাণ সঠিক নয়।');
    }

    // এই কোর্সের Trainer-এর সক্রিয় Payment Methods
    $methods = $course->trainer
        ->trainerPaymentMethods()
        ->where('is_active', true)
        ->pluck('method')
        ->all();

    if (empty($methods)) {
        return back()->with(
            'error',
            'প্রশিক্ষক এখনো কোনো পেমেন্ট মাধ্যম যুক্ত করেননি।'
        );
    }

    $validated = $request->validate([
        'payment_method' => [
            'required',
            Rule::in($methods),
        ],
        'sender_number' => ['required', 'string', 'max:30'],
        'transaction_id' => [
            'required',
            'string',
            'max:100',
            'unique:course_payments,transaction_id',
        ],
        'amount' => ['required', 'numeric', 'gt:0'],
    ], [
        'payment_method.required' => 'পেমেন্ট মাধ্যম নির্বাচন করুন।',
        'payment_method.in' => 'সঠিক পেমেন্ট মাধ্যম নির্বাচন করুন।',
        'sender_number.required' => 'যে নম্বর থেকে টাকা পাঠিয়েছেন সেটি লিখুন।',
        'transaction_id.required' => 'Transaction ID লিখুন।',
        'transaction_id.unique' => 'এই Transaction ID আগে জমা দেওয়া হয়েছে।',
        'amount.required' => 'পেমেন্টের পরিমাণ লিখুন।',
        'amount.numeric' => 'সঠিক পেমেন্টের পরিমাণ লিখুন।',
        'amount.gt' => 'পেমেন্টের পরিমাণ শূন্যের বেশি হতে হবে।',
    ]);

    try {
        DB::transaction(function () use (
            $course,
            $user,
            $validated,
            $payableAmount,
            $initialAmount
        ) {
            $enrollment = CourseEnrollment::where('course_id', $course->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$enrollment) {
                $enrollment = CourseEnrollment::create([
                    'course_id' => $course->id,
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'paid_amount' => 0,
                    'total_amount' => $payableAmount,
                    'enrolled_at' => now(),
                ]);
            }

            if (in_array($enrollment->status, ['suspended', 'cancelled'], true)) {
                throw new \RuntimeException(
                    'আপনার এই কোর্সের ভর্তি বর্তমানে স্থগিত বা বাতিল রয়েছে।'
                );
            }

            $approvedAmount = (float) $enrollment->paid_amount;

            $pendingAmount = (float) $enrollment->payments()
                ->where('status', 'pending')
                ->sum('amount');

            $remainingAmount = max(
                0,
                (float) $enrollment->total_amount
                    - $approvedAmount
                    - $pendingAmount
            );

            if ($remainingAmount <= 0) {
                throw new \RuntimeException(
                    'আপনার এই কোর্সের সব টাকা পরিশোধিত অথবা যাচাই অপেক্ষমাণ।'
                );
            }

            $amount = (float) $validated['amount'];

            // প্রথম পেমেন্ট হলে ন্যূনতম প্রাথমিক জমা দিতে হবে
            if ($approvedAmount <= 0 && $amount < $initialAmount) {
                throw new \RuntimeException(
                    'প্রথম পেমেন্টের ন্যূনতম পরিমাণ ৳' .
                    number_format($initialAmount, 2) . '।'
                );
            }

            if ($amount > $remainingAmount) {
                throw new \RuntimeException(
                    'আপনার বকেয়া ৳' .
                    number_format($remainingAmount, 2) .
                    '। এর বেশি পেমেন্ট জমা দেওয়া যাবে না।'
                );
            }

            CoursePayment::create([
                'enrollment_id' => $enrollment->id,
                'course_id' => $course->id,
                'user_id' => $user->id,
                'payment_method' => $validated['payment_method'],
                'transaction_id' => trim($validated['transaction_id']),
                'sender_number' => trim($validated['sender_number']),
                'amount' => $amount,
                'status' => 'pending',
            ]);
        });
    } catch (\RuntimeException $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }

    return redirect()
        ->route('dashboard.learner.courses.show', $course)
        ->with(
            'success',
            'আপনার পেমেন্ট তথ্য জমা হয়েছে। প্রশিক্ষক যাচাই করার পর নিশ্চিত করবেন।'
        );
}






}