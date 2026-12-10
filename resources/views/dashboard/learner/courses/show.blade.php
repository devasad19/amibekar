@extends('layouts.dashboard')

@section('title', $course->title)

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('dashboard.learner.courses.index') }}"
       class="text-sm text-emerald-700 font-semibold">
        ← সব কোর্সে ফিরে যান
    </a>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Course Information --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white border rounded-2xl overflow-hidden">

                <div class="h-64 bg-gray-100">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/app/public/'.$course->thumbnail) }}"
                             alt="{{ $course->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="h-full flex items-center justify-center text-6xl">📚</div>
                    @endif
                </div>

                <div class="p-6">

                    <span class="text-xs text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                        {{ $course->category->name ?? 'অন্যান্য' }}
                    </span>

                    <h1 class="text-2xl font-bold text-gray-800 mt-4">
                        {{ $course->title }}
                    </h1>

                    <p class="text-sm text-gray-500 mt-3">
                        প্রশিক্ষক: {{ $course->trainer->name ?? 'নির্ধারিত নয়' }}
                    </p>

                    <p class="text-gray-600 mt-5 leading-7">
                        {{ $course->short_description }}
                    </p>

                    <div class="border-t mt-5 pt-5">
                        <h2 class="font-bold text-gray-800 mb-2">কোর্স সম্পর্কে</h2>
                        <div class="text-sm text-gray-600 leading-7 whitespace-pre-line">
                            {{ $course->description }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Curriculum --}}
            <div class="bg-white border rounded-2xl p-5">

                <h2 class="text-lg font-bold text-gray-800 mb-4">
                    কোর্সের পাঠ্যসূচি
                </h2>

                <div class="space-y-4">

                    @forelse($course->sections as $section)

                        <div class="border rounded-xl overflow-hidden">

                            <div class="bg-gray-50 p-4">
                                <h3 class="font-bold text-gray-800">
                                    {{ $loop->iteration }}. {{ $section->title }}
                                </h3>

                                @if($section->description)
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $section->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="divide-y">

                                @forelse($section->lessons as $lesson)
                                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <span>📖</span>
                                            <span class="text-sm text-gray-700">
                                                {{ $lesson->title }}
                                            </span>
                                        </div>

                                        <span class="text-xs text-gray-400 whitespace-nowrap">
                                            @if($lesson->content_type === 'video')
                                                ভিডিও
                                            @elseif($lesson->content_type === 'article')
                                                লেখা
                                            @else
                                                ফাইল
                                            @endif

                                            @if($lesson->duration_minutes)
                                                · {{ $lesson->duration_minutes }} মিনিট
                                            @endif
                                        </span>
                                    </div>
                                @empty
                                    <p class="p-4 text-sm text-gray-400">
                                        এই অংশে এখনো কোনো লেসন যুক্ত হয়নি।
                                    </p>
                                @endforelse

                            </div>

                        </div>

                    @empty
                        <p class="text-sm text-gray-500">
                            এই কোর্সের পাঠ্যসূচি এখনো যুক্ত করা হয়নি।
                        </p>
                    @endforelse

                </div>
            </div>

        </div>

        {{-- Enrollment Card --}}

{{-- Enrollment Card --}}
<div>
    @php
        $coursePrice = (float) $course->price;
        $discount = (float) ($course->discount_price ?? 0);
        $payableAmount = max(0, $coursePrice - $discount);

        $initialPayment = (float) ($course->initial_payment_amount ?? 0);
        $remainingAmount = max(0, $payableAmount - $initialPayment);

        $paymentMethods = config('manual_payment.methods', []);
    @endphp

   

    <div class="bg-white border border-gray-200 rounded-2xl p-5 lg:sticky lg:top-5 shadow-sm">

        {{-- Price --}}
        <div class="border-b pb-5">

            <p class="text-sm text-gray-500 mb-2">কোর্স ফি</p>

            @if($payableAmount <= 0)
                <div class="text-2xl font-extrabold text-emerald-600">
                    বিনামূল্যে
                </div>
            @else
                <div class="flex items-center flex-wrap gap-2">

                    @if($discount > 0)
                        <span class="text-sm text-gray-400 line-through">
                            ৳{{ number_format($coursePrice, 0) }}
                        </span>
                    @endif

                    <span class="text-3xl font-extrabold text-gray-800">
                        ৳{{ number_format($payableAmount, 0) }}
                    </span>
                </div>

                @if($discount > 0)
                    <p class="text-xs text-emerald-600 mt-1">
                        ৳{{ number_format($discount, 0) }} ছাড়
                    </p>
                @endif

                <div class="mt-4 bg-emerald-50 border border-emerald-100 rounded-xl p-3">
                    <p class="text-xs text-emerald-700">
                        ভর্তির সময় জমা
                    </p>

                    <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                        ৳{{ number_format($initialPayment, 0) }}
                    </p>

                    @if($remainingAmount > 0)
                        <p class="text-xs text-gray-600 mt-1">
                            বাকি ৳{{ number_format($remainingAmount, 0) }}
                            পরবর্তীতে পরিশোধ করতে পারবেন।
                        </p>
                    @endif
                </div>
            @endif

        </div>

        {{-- Course Information --}}
        <div class="space-y-3 py-5 text-sm text-gray-600">

            <div class="flex justify-between">
                <span>লেসন</span>
                <strong>{{ $course->lessons()->count() }} টি</strong>
            </div>

            <div class="flex justify-between">
                <span>পর্যায়</span>
                <strong>{{ $course->course_level }}</strong>
            </div>

            <div class="flex justify-between">
                <span>ধরন</span>
                <strong>{{ $course->course_type }}</strong>
            </div>

            <div class="flex justify-between">
                <span>ভাষা</span>
                <strong>{{ $course->language }}</strong>
            </div>

        </div>

        {{-- Enrollment / Payment --}}
@php
    $coursePrice = (float) $course->price;
    $discount = (float) ($course->discount_price ?? 0);
    $payableAmount = max(0, $coursePrice - $discount);

    $initialPayment = (float) ($course->initial_payment_amount ?? 0);

    $paidAmount = (float) ($enrollment?->paid_amount ?? 0);

    $pendingAmount = (float) (
        $enrollment?->payments()
            ->where('status', 'pending')
            ->sum('amount') ?? 0
    );

    $remainingAmount = max(0, $payableAmount - $paidAmount);
    $availableDue = max(0, $remainingAmount - $pendingAmount);

    $trainerMethods = $course->trainer->trainerPaymentMethods
        ->where('is_active', true);

    $methodNames = [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
        'rocket' => 'Rocket',
    ];
@endphp

<div class="bg-white border rounded-xl p-4 space-y-4">

    <h3 class="font-bold text-gray-800">কোর্স ফি ও পেমেন্ট</h3>

    <div class="space-y-2 text-sm">

        <div class="flex justify-between">
            <span class="text-gray-500">কোর্স ফি</span>
            <span>৳{{ number_format($coursePrice, 2) }}</span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-500">ছাড়</span>
            <span class="text-green-600">
                ৳{{ number_format($discount, 2) }}
            </span>
        </div>

        <div class="flex justify-between font-bold">
            <span>পরিশোধযোগ্য</span>
            <span>৳{{ number_format($payableAmount, 2) }}</span>
        </div>

        @if($enrollment)
            <div class="flex justify-between">
                <span class="text-gray-500">অনুমোদিত জমা</span>
                <span class="text-green-700">
                    ৳{{ number_format($paidAmount, 2) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">যাচাই অপেক্ষমাণ</span>
                <span class="text-amber-600">
                    ৳{{ number_format($pendingAmount, 2) }}
                </span>
            </div>

            <div class="flex justify-between font-bold border-t pt-2">
                <span>বাকি</span>
                <span class="text-red-600">
                    ৳{{ number_format($remainingAmount, 2) }}
                </span>
            </div>
        @else
            <div class="flex justify-between">
                <span class="text-gray-500">প্রাথমিক জমা</span>
                <span class="font-semibold">
                    ৳{{ number_format($initialPayment, 2) }}
                </span>
            </div>
        @endif

    </div>

    @if($enrollment && $enrollment->status === 'active')
        <div class="bg-green-50 text-green-700 rounded-lg p-3 text-sm">
            আপনার ভর্তি সক্রিয় হয়েছে। আপনি কোর্সে অংশ নিতে পারবেন।
        </div>
    @elseif($enrollment && $enrollment->status === 'pending')
        <div class="bg-amber-50 text-amber-700 rounded-lg p-3 text-sm">
            আপনার ভর্তি পেমেন্ট যাচাইয়ের অপেক্ষায় রয়েছে।
        </div>
    @endif

    @if($availableDue > 0 && (!$enrollment || $enrollment->status === 'active' || $enrollment->status === 'pending'))

        @if($trainerMethods->isNotEmpty())

            <div class="border-t pt-4 space-y-3">

                <h4 class="font-semibold text-gray-800">
                    প্রশিক্ষকের পেমেন্ট নম্বর
                </h4>

                @foreach($trainerMethods as $method)
                    <div class="flex items-center justify-between gap-3 bg-gray-50 border rounded-lg p-3">
                        <div>
                            <div class="font-semibold text-sm">
                                {{ $methodNames[$method->method] ?? ucfirst($method->method) }}
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ $method->account_number }}
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $method->account_type === 'merchant' ? 'Merchant' : 'Personal' }}
                            </div>
                        </div>

                        <button type="button"
                            onclick="navigator.clipboard.writeText(@js($method->account_number)).then(() => alert('নম্বর কপি হয়েছে'))"
                            class="px-3 py-2 text-xs rounded-lg bg-white border">
                            কপি
                        </button>
                    </div>
                @endforeach

            </div>

            <form method="POST"
                action="{{ route('dashboard.learner.courses.payment.store', $course) }}"
                class="border-t pt-4 space-y-3">

                @csrf

                <h4 class="font-semibold text-gray-800">
                    পেমেন্টের তথ্য জমা দিন
                </h4>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        পেমেন্ট মাধ্যম
                    </label>

                    <select name="payment_method" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                        <option value="">নির্বাচন করুন</option>

                        @foreach($trainerMethods as $method)
                            <option value="{{ $method->method }}"
                                @selected(old('payment_method') === $method->method)>
                                {{ $methodNames[$method->method] ?? ucfirst($method->method) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        যে নম্বর থেকে টাকা পাঠিয়েছেন
                    </label>
                    <input type="text" name="sender_number"
                        value="{{ old('sender_number') }}"
                        required maxlength="30"
                        class="w-full border rounded-lg px-3 py-2 text-sm"
                        placeholder="01XXXXXXXXX">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Transaction ID
                    </label>
                    <input type="text" name="transaction_id"
                        value="{{ old('transaction_id') }}"
                        required maxlength="100"
                        class="w-full border rounded-lg px-3 py-2 text-sm"
                        placeholder="Transaction ID লিখুন">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        কত টাকা পাঠিয়েছেন?
                    </label>
                    <input type="number" name="amount"
                        value="{{ old('amount', $paidAmount <= 0 ? $initialPayment : '') }}"
                        min="{{ $paidAmount <= 0 ? $initialPayment : '0.01' }}"
                        max="{{ $availableDue }}"
                        step="0.01"
                        required
                        class="w-full border rounded-lg px-3 py-2 text-sm"
                        placeholder="টাকার পরিমাণ">
                    <p class="text-xs text-gray-500 mt-1">
                        @if($paidAmount <= 0)
                            সর্বনিম্ন প্রথম জমা: ৳{{ number_format($initialPayment, 2) }}
                        @else
                            অবশিষ্ট জমা: ৳{{ number_format($availableDue, 2) }}
                        @endif
                    </p>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg py-3 text-sm">
                    পেমেন্ট তথ্য জমা দিন
                </button>

            </form>

        @else
            <div class="bg-amber-50 text-amber-700 rounded-lg p-3 text-sm">
                প্রশিক্ষক এখনো কোনো পেমেন্ট মাধ্যম যুক্ত করেননি। পরে চেষ্টা করুন।
            </div>
        @endif

    @elseif($availableDue <= 0 && $enrollment)
        <div class="bg-green-50 text-green-700 rounded-lg p-3 text-sm">
            আপনার কোনো বকেয়া পেমেন্ট নেই।
        </div>
    @endif

</div>


@if($enrollment && $enrollment->payments->isNotEmpty())
    <div class="border-t pt-4 space-y-3">
        <h4 class="font-semibold text-gray-800">পেমেন্টের ইতিহাস</h4>

        @foreach($enrollment->payments as $payment)
            <div class="border rounded-lg p-3 text-sm space-y-1">
                <div class="flex justify-between gap-2">
                    <span class="font-semibold">
                        ৳{{ number_format($payment->amount, 2) }}
                    </span>

                    @if($payment->status === 'approved')
                        <span class="text-green-700">অনুমোদিত</span>
                    @elseif($payment->status === 'pending')
                        <span class="text-amber-600">যাচাই অপেক্ষমাণ</span>
                    @else
                        <span class="text-red-600">বাতিল</span>
                    @endif
                </div>

                <p class="text-gray-500">
                    মাধ্যম:
                    {{ $methodNames[$payment->payment_method] ?? $payment->payment_method }}
                </p>

                <p class="text-gray-500">
                    Transaction ID: {{ $payment->transaction_id }}
                </p>

                @if($payment->status === 'rejected' && $payment->rejection_reason)
                    <p class="text-red-600">
                        বাতিলের কারণ: {{ $payment->rejection_reason }}
                    </p>
                @endif

                <p class="text-xs text-gray-400">
                    {{ $payment->created_at->format('d-m-Y h:i A') }}
                </p>
            </div>
        @endforeach
    </div>
@endif

    </div>
</div>


</div>
@endsection