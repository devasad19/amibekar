
@extends('layouts.dashboard')

@section('title', 'আমার শিক্ষার্থীরা')

@section('content')
<div class="space-y-4">

    <div>
        <h1 class="text-xl font-bold text-gray-800">আমার শিক্ষার্থীরা</h1>
        <p class="text-xs text-gray-500 mt-1">আপনার কোর্সে ভর্তি হওয়া শিক্ষার্থীদের তালিকা।</p>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <form method="GET" class="bg-white border rounded-xl p-3 grid sm:grid-cols-3 gap-2">

        <input name="search" value="{{ request('search') }}"
               placeholder="নাম বা ইমেইল দিয়ে খুঁজুন"
               class="border rounded-lg px-3 py-2 text-sm">

        <select name="course_id" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">সকল কোর্স</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                    {{ $course->title }}
                </option>
            @endforeach
        </select>

        <select name="status" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">সকল অবস্থা</option>
            <option value="active" @selected(request('status') === 'active')>সক্রিয়</option>
            <option value="suspended" @selected(request('status') === 'suspended')>স্থগিত</option>
       <option value="pending" @selected(request('status') === 'pending')>
    পেমেন্ট যাচাই অপেক্ষমাণ
</option>
        </select>

        <div class="sm:col-span-3 flex justify-end gap-2">
            <a href="{{ route('dashboard.trainer.students.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">রিসেট</a>
            <button class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm">খুঁজুন</button>
        </div>

    </form>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">শিক্ষার্থী</th>
                        <th class="px-4 py-3">কোর্স</th>
                        <th class="px-4 py-3">ভর্তির তারিখ</th>
                        <th class="px-4 py-3">অবস্থা</th>
                        <th class="px-4 py-3 text-right">বিস্তারিত</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">
                                    {{ $enrollment->user->name ?? 'নাম পাওয়া যায়নি' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $enrollment->user->email ?? '' }}
                                </div>
                            </td>

                            <td class="px-4 py-3 min-w-40">
                                {{ $enrollment->course->title ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                {{ $enrollment->enrolled_at?->format('d-m-Y') ?? '-' }}
                            </td>

<td class="px-4 py-3">
    @if($enrollment->status === 'active')
        <span class="px-2 py-1 rounded-full text-xs bg-green-50 text-green-700">
            সক্রিয়
        </span>
    @elseif($enrollment->status === 'pending')
        <span class="px-2 py-1 rounded-full text-xs bg-amber-50 text-amber-700">
            পেমেন্ট যাচাই অপেক্ষমাণ
        </span>
    @elseif($enrollment->status === 'suspended')
        <span class="px-2 py-1 rounded-full text-xs bg-red-50 text-red-700">
            স্থগিত
        </span>
    @else
        <span class="px-2 py-1 rounded-full text-xs bg-gray-50 text-gray-700">
            {{ $enrollment->status }}
        </span>
    @endif
</td>

                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('dashboard.trainer.students.show', $enrollment) }}"
                                   class="text-emerald-700 font-semibold text-xs whitespace-nowrap">
                                    বিস্তারিত
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-500">
                                কোনো শিক্ষার্থী পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-3">{{ $enrollments->links() }}</div>

    </div>

</div>
@endsection
