
@extends('layouts.dashboard')

@section('title', 'আমার পোস্ট করা কাজ')

@section('content')
<div class="space-y-4">

    <div class="flex justify-between items-center gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">আমার পোস্ট করা কাজ</h1>
            <p class="text-xs text-gray-500 mt-1">আপনার প্রকাশিত ও সংরক্ষিত পোস্ট পরিচালনা করুন।</p>
        </div>

        <a href="{{ route('dashboard.worker.works.create') }}"
           class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
            + নতুন পোস্ট
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">কাজের শিরোনাম</th>
                        <th class="px-4 py-3">কর্মী</th>
                        <th class="px-4 py-3">আবেদন</th>
                        <th class="px-4 py-3">অবস্থা</th>
                        <th class="px-4 py-3 text-right">পরিচালনা</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($works as $work)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-gray-800 min-w-40">
                                {{ $work->title }}
                                <div class="text-xs text-gray-400 font-normal mt-1">
                                    {{ $work->created_at->format('d-m-Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $work->workers_needed }} জন</td>
                            <td class="px-4 py-3">{{ $work->applications_count }} জন</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded-full {{ $work->status === 'published' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $work->status === 'published' ? 'প্রকাশিত' : $work->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end items-center gap-2 whitespace-nowrap">
                                    <a href="{{ route('dashboard.worker.applicants.index', $work) }}"
                                       class="text-xs text-blue-700">আবেদনকারী</a>

                                    <a href="{{ route('dashboard.worker.my-works.edit', $work) }}"
                                       class="text-xs text-emerald-700">সম্পাদনা</a>

                                    <form method="POST"
                                          action="{{ route('dashboard.worker.my-works.destroy', $work) }}"
                                          onsubmit="return confirm('এই পোস্টটি মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs text-red-600">মুছুন</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                এখনো কোনো কাজ পোস্ট করেননি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $works->links() }}</div>
    </div>
</div>
@endsection
