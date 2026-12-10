<?php

namespace App\Http\Controllers\Dashboard\Trainer;

use App\Http\Controllers\Controller;
use App\Models\CoursePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrainerPaymentController extends Controller
{
    /**
     * Trainer-এর নিজের কোর্সের Pending Payment তালিকা।
     */
    public function index(Request $request)
    {
        $query = CoursePayment::with([
                'user',
                'course',
                'enrollment',
            ])
            ->whereHas('course', function ($q) {
                $q->where('trainer_id', auth()->id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('sender_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('dashboard.trainer.payments.index', compact('payments'));
    }

    /**
     * Payment Approve এবং Enrollment Active।
     */
    public function approve(CoursePayment $payment)
    {
        // Trainer শুধু নিজের কোর্সের Payment Approve করতে পারবেন।
        abort_unless(
            $payment->course()
                ->where('trainer_id', auth()->id())
                ->exists(),
            403
        );

        DB::transaction(function () use ($payment) {

            $lockedPayment = CoursePayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'এই পেমেন্টটি ইতোমধ্যে যাচাই করা হয়েছে।',
                ]);
            }

            $enrollment = $lockedPayment->enrollment()
                ->lockForUpdate()
                ->firstOrFail();

            $paidAmount = (float) $enrollment->paid_amount;
            $totalAmount = (float) $enrollment->total_amount;
            $paymentAmount = (float) $lockedPayment->amount;

            $remainingAmount = max(0, $totalAmount - $paidAmount);

            if ($paymentAmount > $remainingAmount) {
                throw ValidationException::withMessages([
                    'payment' => 'এই পেমেন্ট অনুমোদন করলে মোট জমা কোর্স ফির বেশি হয়ে যাবে।',
                ]);
            }

            $newPaidAmount = $paidAmount + $paymentAmount;

            $lockedPayment->update([
                'status' => 'approved',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            $enrollment->update([
                'paid_amount' => $newPaidAmount,
                'payment_status' => $newPaidAmount >= $totalAmount
                    ? 'paid'
                    : 'partial',
                'status' => 'active',
            ]);
        });

        return back()->with(
            'success',
            'পেমেন্ট অনুমোদিত হয়েছে। শিক্ষার্থীর ভর্তি সক্রিয় করা হয়েছে।'
        );
    }

    /**
     * Payment Reject।
     */
    public function reject(Request $request, CoursePayment $payment)
    {
        abort_unless(
            $payment->course()
                ->where('trainer_id', auth()->id())
                ->exists(),
            403
        );

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'পেমেন্ট বাতিলের কারণ লিখুন।',
            'rejection_reason.max' => 'বাতিলের কারণ সর্বোচ্চ ১০০০ অক্ষরের হতে পারবে।',
        ]);

        DB::transaction(function () use ($payment, $validated) {

            $lockedPayment = CoursePayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'এই পেমেন্টটি ইতোমধ্যে যাচাই করা হয়েছে।',
                ]);
            }

            $lockedPayment->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            // আগে কোনো পেমেন্ট Approve না হয়ে থাকলে Enrollment Pending থাকবে।
            // আগে Active হয়ে থাকলে Active-ই থাকবে।
            $enrollment = $lockedPayment->enrollment()
                ->lockForUpdate()
                ->firstOrFail();

            if ((float) $enrollment->paid_amount <= 0) {
                $enrollment->update([
                    'status' => 'pending',
                    'payment_status' => 'pending',
                ]);
            }
        });

        return back()->with(
            'success',
            'পেমেন্ট বাতিল করা হয়েছে। শিক্ষার্থীকে বাতিলের কারণ দেখানো হবে।'
        );
    }
}