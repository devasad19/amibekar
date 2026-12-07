
<div class="space-y-6">

    {{-- Welcome --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 to-indigo-600 p-6 md:p-8 text-white">

        <div class="relative z-10 max-w-xl">
            <p class="text-blue-100 text-sm mb-2">
                চাকরির নতুন সুযোগের অপেক্ষায়?
            </p>

            <h2 class="text-2xl md:text-3xl font-bold">
                স্বাগতম, {{ $user->name }}!
            </h2>

            <p class="mt-3 text-blue-100 text-sm leading-6">
                আপনার দক্ষতা ও যোগ্যতা অনুযায়ী উপযুক্ত চাকরি খুঁজুন।
                নিজের CV তৈরি করুন এবং চাকরিতে আবেদন করুন।
            </p>

            <div class="flex flex-wrap gap-3 mt-6">
                <a href="{{ route('dashboard.modules.show', ['module' => 'browse-jobs']) }}"
                   class="px-5 py-3 bg-white text-blue-700 rounded-xl font-semibold text-sm">
                    চাকরি খুঁজুন
                </a>

                <a href="{{ route('dashboard.job-seeker.cv-builder.index') }}"
                   class="px-5 py-3 bg-blue-500 text-white rounded-xl font-semibold text-sm">
                    CV তৈরি করুন
                </a>
            </div>
        </div>

        <div class="absolute -right-10 -bottom-20 w-64 h-64 rounded-full bg-white/10"></div>
    </div>

    {{-- Statistics --}}
 
{{-- Statistics --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4">

    <div class="bg-white rounded-2xl border p-5">
        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i data-lucide="briefcase"></i>
        </div>
        <p class="text-sm text-gray-500 mt-4">মোট আবেদন</p>
        <h3 class="text-2xl font-bold mt-1">{{ $totalApplications }}</h3>
    </div>

    <div class="bg-white rounded-2xl border p-5">
        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="clock"></i>
        </div>
        <p class="text-sm text-gray-500 mt-4">অপেক্ষমাণ আবেদন</p>
        <h3 class="text-2xl font-bold mt-1">{{ $pendingApplications }}</h3>
    </div>

    <div class="bg-white rounded-2xl border p-5">
        <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
            <i data-lucide="check-circle"></i>
        </div>
        <p class="text-sm text-gray-500 mt-4">নির্বাচিত</p>
        <h3 class="text-2xl font-bold mt-1">{{ $selectedApplications }}</h3>
    </div>

    <div class="bg-white rounded-2xl border p-5">
        <div class="w-11 h-11 rounded-xl {{ $hasCv ? 'bg-green-50 text-green-600' : 'bg-purple-50 text-purple-600' }} flex items-center justify-center">
            <i data-lucide="file-text"></i>
        </div>
        <p class="text-sm text-gray-500 mt-4">CV অবস্থা</p>

        <h3 class="text-lg font-bold mt-2">
            {{ $hasCv ? 'CV প্রস্তুত আছে' : 'CV তৈরি করা হয়নি' }}
        </h3>

        <a href="{{ route('dashboard.job-seeker.cv-builder.index') }}"
           class="text-sm text-blue-600 font-semibold mt-2 inline-block">
            {{ $hasCv ? 'CV পরিচালনা করুন' : 'CV তৈরি করুন' }} →
        </a>
    </div>

</div>


    {{-- Main Content --}}
    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-bold text-lg">চাকরি অনুসন্ধান</h3>
                <span class="text-sm text-blue-600">সব চাকরি দেখুন</span>
            </div>

            <div class="space-y-3">
                <a href="{{ url('/jobs') }}"
                   class="flex items-center gap-4 p-4 rounded-xl bg-blue-50 hover:bg-blue-100">
                    <i data-lucide="search" class="text-blue-600"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">চাকরি খুঁজুন</h4>
                        <p class="text-xs text-gray-500 mt-1">আপনার যোগ্যতা অনুযায়ী চাকরি খুঁজুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>

                <a href="{{ url('/jobs') }}"
                   class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 hover:bg-gray-100">
                    <i data-lucide="laptop" class="text-indigo-600"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">অনলাইন ও রিমোট চাকরি</h4>
                        <p class="text-xs text-gray-500 mt-1">ঘরে বসে কাজের সুযোগ খুঁজুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>

                <a href="{{ route('dashboard.job-seeker.applications.index') }}"
                   class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 hover:bg-gray-100">
                    <i data-lucide="send" class="text-green-600"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">আমার আবেদন</h4>
                        <p class="text-xs text-gray-500 mt-1">আবেদনের বর্তমান অবস্থা দেখুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>
            </div>
        </div>

        <div class="bg-white border rounded-2xl p-5 md:p-6">
            <h3 class="font-bold text-lg mb-4">প্রোফাইল প্রস্তুতি</h3>

            <div class="p-4 bg-blue-50 rounded-xl">
                <i data-lucide="user-round" class="text-blue-600 mb-3"></i>
                <h4 class="font-semibold">আপনার প্রোফাইল সম্পূর্ণ করুন</h4>
                <p class="text-sm text-gray-600 mt-2">
                    পূর্ণাঙ্গ প্রোফাইল চাকরিদাতার কাছে আপনার যোগ্যতা তুলে ধরতে সাহায্য করবে।
                </p>

                <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
                   class="inline-block mt-4 text-blue-700 font-semibold text-sm">
                    প্রোফাইল সম্পাদনা →
                </a>
            </div>
        </div>

    </div>


{{-- Recent Applications --}}
<div class="bg-white border rounded-2xl p-5 md:p-6">

    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
        <div>
            <h3 class="font-bold text-lg">সর্বশেষ আবেদনসমূহ</h3>
            <p class="text-sm text-gray-500 mt-1">
                আপনার সাম্প্রতিক চাকরির আবেদনগুলোর অবস্থা
            </p>
        </div>

        <a href="{{ route('dashboard.job-seeker.applications.index') }}"
           class="text-sm text-blue-600 font-semibold">
            সব আবেদন দেখুন →
        </a>
    </div>

    @forelse($recentApplications as $application)

        @php
            $statusLabels = [
                'pending' => 'অপেক্ষমাণ',
                'reviewing' => 'পর্যালোচনাধীন',
                'shortlisted' => 'প্রাথমিকভাবে নির্বাচিত',
                'selected' => 'নির্বাচিত',
                'rejected' => 'বাতিল',
            ];

            $statusColors = [
                'pending' => 'bg-amber-50 text-amber-700',
                'reviewing' => 'bg-blue-50 text-blue-700',
                'shortlisted' => 'bg-indigo-50 text-indigo-700',
                'selected' => 'bg-green-50 text-green-700',
                'rejected' => 'bg-red-50 text-red-700',
            ];
        @endphp

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b last:border-0 py-4">

            <div>
                <h4 class="font-semibold text-gray-800">
                    {{ $application->job?->title ?? 'চাকরির বিজ্ঞপ্তি পাওয়া যায়নি' }}
                </h4>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $application->job?->organization?->name ?? 'প্রতিষ্ঠানের নাম পাওয়া যায়নি' }}
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    আবেদন:
                    {{ $application->applied_at?->format('d-m-Y') ?? $application->created_at?->format('d-m-Y') }}
                </p>
            </div>

            <span class="inline-flex w-fit px-3 py-1.5 rounded-full text-xs font-semibold
                {{ $statusColors[$application->status] ?? 'bg-gray-100 text-gray-600' }}">

                {{ $statusLabels[$application->status] ?? $application->status }}

            </span>

        </div>

    @empty

        <div class="text-center py-10">
            <i data-lucide="file-search" class="w-10 h-10 mx-auto text-gray-300"></i>

            <h4 class="font-semibold text-gray-700 mt-3">
                এখনো কোনো চাকরিতে আবেদন করেননি
            </h4>

            <p class="text-sm text-gray-500 mt-1">
                আপনার যোগ্যতা অনুযায়ী চাকরি খুঁজে আবেদন শুরু করুন।
            </p>

            <a href="{{ url('/jobs') }}"
               class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold">
                চাকরি খুঁজুন
            </a>
        </div>

    @endforelse

</div>








</div>
