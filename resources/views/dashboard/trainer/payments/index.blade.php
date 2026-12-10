@extends('layouts.dashboard')

@section('title', 'পেমেন্ট যাচাই')

@section('content')
<div class="space-y-4">

    <div>
        <h1 class="text-xl font-bold text-gray-800">পেমেন্ট যাচাই</h1>
        <p class="text-xs text-gray-500 mt-1">
            শিক্ষার্থীদের পাঠানো পেমেন্ট যাচাই করে অনুমোদন বা বাতিল করুন।
        </p>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET" class="bg-white border rounded-xl p-3 grid sm:grid-cols-3 gap-2">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="শিক্ষার্থী, কোর্স বা Transaction ID"
            class="border rounded-lg px-3 py-2 text-sm"
        >

        <select name="status" class="border rounded-lg px-3 py-2 text-sm">
            <option value="pending" @selected(request('status', 'pending') === 'pending')>
                যাচাই অপেক্ষমাণ
            </option>
            <option value="approved" @selected(request('status') === 'approved')>
                অনুমোদিত
            </option>
            <option value="rejected" @selected(request('status') === 'rejected')>
                বাতিল
            </option>
        </select>

        <div class="flex gap-2">
            <button class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">
                খুঁজুন
            </button>

            <a href="{{ route('dashboard.trainer.payments.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">
                রিসেট
            </a>
        </div>

    </form>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">শিক্ষার্থী</th>
                        <th class="px-4 py-3">কোর্স</th>
                        <th class="px-4 py-3">পেমেন্ট</th>
                        <th class="px-4 py-3">Transaction</th>
                        <th class="px-4 py-3">অবস্থা</th>
                        <th class="px-4 py-3 text-right">যাচাই</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($payments as $payment)
                        <tr>
                            <td class="px-4 py-3 min-w-40">
                                <div class="font-semibold text-gray-800">
                                    {{ $payment->user->name ?? 'নাম পাওয়া যায়নি' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $payment->user->email ?? '' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    প্রেরক: {{ $payment->sender_number }}
                                </div>
                            </td>

                            <td class="px-4 py-3 min-w-40">
                                {{ $payment->course->title ?? '-' }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-gray-800">
                                    ৳{{ number_format($payment->amount, 2) }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ strtoupper($payment->payment_method) }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $payment->created_at->format('d-m-Y h:i A') }}
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <span class="font-mono text-xs break-all">
                                    {{ $payment->transaction_id }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                @if($payment->status === 'pending')
                                    <span class="px-2 py-1 rounded-full text-xs bg-amber-50 text-amber-700">
                                        অপেক্ষমাণ
                                    </span>
                                @elseif($payment->status === 'approved')
                                    <span class="px-2 py-1 rounded-full text-xs bg-green-50 text-green-700">
                                        অনুমোদিত
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-red-50 text-red-700">
                                        বাতিল
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right min-w-44">
                                @if($payment->status === 'pending')

                                    <form method="POST"
                                        action="{{ route('dashboard.trainer.payments.approve', $payment) }}"
                                        onsubmit="return confirm('আপনি কি নিশ্চিত যে পেমেন্টটি যাচাই করে অনুমোদন করেছেন?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="w-full px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
                                            পেমেন্ট অনুমোদন
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('dashboard.trainer.payments.reject', $payment) }}"
                                        class="mt-2 space-y-2">
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="rejection_reason"
                                            required
                                            maxlength="1000"
                                            placeholder="বাতিলের কারণ লিখুন"
                                            class="w-full border rounded-lg px-2 py-2 text-xs"
                                        >

                                        <button type="submit"
                                            onclick="return confirm('আপনি কি পেমেন্টটি বাতিল করতে চান?')"
                                            class="w-full px-3 py-2 bg-red-50 text-red-700 rounded-lg text-xs font-semibold">
                                            পেমেন্ট বাতিল
                                        </button>
                                    </form>

                                @elseif($payment->status === 'rejected')
                                    <div class="text-xs text-red-600 text-left">
                                        {{ $payment->rejection_reason }}
                                    </div>
                                @else
                                    <span class="text-xs text-green-700">
                                        যাচাই সম্পন্ন
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-gray-500">
                                কোনো পেমেন্ট পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $payments->links() }}
        </div>

    </div>
</div>
@endsection