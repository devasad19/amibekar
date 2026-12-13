
<div class="space-y-6">

    {{-- Welcome --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-emerald-700 to-teal-600 rounded-2xl p-6 md:p-8 text-white">

        <div class="relative z-10">
            <div class="text-emerald-100 text-sm mb-2">
                বিনিয়োগ প্রত্যাশী ড্যাশবোর্ড
            </div>

            <h2 class="text-2xl md:text-3xl font-bold">
                স্বাগতম, {{ $user->name }}!
            </h2>

            <p class="text-sm md:text-base text-emerald-50 mt-3 max-w-2xl leading-7">
                আপনার ব্যবসা বা উদ্যোগের জন্য বিনিয়োগের আবেদন প্রকাশ,
                বিনিয়োগকারীদের প্রস্তাব গ্রহণ এবং নিজের পাঠানো আবেদনগুলোর
                অগ্রগতি এখান থেকে পরিচালনা করুন।
            </p>
        </div>

        <div class="absolute -right-8 -bottom-12 opacity-10">
            <i class="fa-solid fa-handshake text-[180px]"></i>
        </div>

    </div>


    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- Profile --}}
        <a href="{{ route('dashboard.roles.setup', ['role' => 'seeking-investment']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-5 hover:border-emerald-200 hover:shadow-sm transition">

            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fa-regular fa-user text-lg"></i>
                </div>

                <i class="fa-solid fa-arrow-up-right-from-square text-gray-300"></i>
            </div>

            <div class="mt-4">
                <div class="text-sm text-gray-500">
                    বিনিয়োগ প্রত্যাশীর প্রোফাইল
                </div>

                <div class="text-lg font-bold text-gray-800 mt-1">
                    প্রোফাইল দেখুন
                </div>
            </div>

        </a>


        {{-- Published Requests --}}
        <a href="{{ route('dashboard.modules.show', ['module' => 'investment-requests']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-5 hover:border-blue-200 hover:shadow-sm transition">

            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-bullhorn text-lg"></i>
                </div>

                <i class="fa-solid fa-arrow-up-right-from-square text-gray-300"></i>
            </div>

            <div class="mt-4">
                <div class="text-sm text-gray-500">
                    প্রকাশিত বিনিয়োগের আবেদন
                </div>

                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $publishedRequestsCount ?? 0 }}
                </div>
            </div>

        </a>


        {{-- Received Proposals --}}
        <a href="{{ route('dashboard.modules.show', ['module' => 'received-investment-proposals']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-5 hover:border-purple-200 hover:shadow-sm transition">

            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="fa-regular fa-handshake text-lg"></i>
                </div>

                <i class="fa-solid fa-arrow-up-right-from-square text-gray-300"></i>
            </div>

            <div class="mt-4">
                <div class="text-sm text-gray-500">
                    প্রাপ্ত বিনিয়োগ প্রস্তাব
                </div>

                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $receivedProposalsCount ?? 0 }}
                </div>
            </div>

        </a>


        {{-- My Applications --}}
        <a href="{{ route('dashboard.modules.show', ['module' => 'seeking-investment-applications']) }}"
           class="bg-white rounded-2xl border border-gray-100 p-5 hover:border-amber-200 hover:shadow-sm transition">

            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fa-regular fa-paper-plane text-lg"></i>
                </div>

                <i class="fa-solid fa-arrow-up-right-from-square text-gray-300"></i>
            </div>

            <div class="mt-4">
                <div class="text-sm text-gray-500">
                    আমার আবেদন
                </div>

                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $myApplicationsCount ?? 0 }}
                </div>
            </div>

        </a>

    </div>


    {{-- Profile Summary --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 md:p-6">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

            <div>
                <h3 class="font-bold text-gray-800">
                    বিনিয়োগ প্রত্যাশীর প্রোফাইল
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    আপনার পরিচয় ও ব্যবসার সংক্ষিপ্ত তথ্য
                </p>
            </div>

            <a href="{{ route('dashboard.roles.setup', ['role' => 'seeking-investment']) }}"
               class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">

                <i class="fa-regular fa-pen-to-square mr-1"></i>
                প্রোফাইল সম্পাদনা

            </a>

        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <div>
                <div class="text-xs text-gray-500 mb-1">
                    ব্যবসার পর্যায়
                </div>

                <div class="font-semibold text-gray-800 text-sm">
                    {{ $roleProfile->data['business_stage'] ?? 'তথ্য নেই' }}
                </div>
            </div>


            <div>
                <div class="text-xs text-gray-500 mb-1">
                    বিনিয়োগের ধরন
                </div>

                <div class="font-semibold text-gray-800 text-sm">
                    {{ $roleProfile->data['investment_model'] ?? 'তথ্য নেই' }}
                </div>
            </div>


            <div>
                <div class="text-xs text-gray-500 mb-1">
                    পছন্দের অবস্থান
                </div>

                <div class="font-semibold text-gray-800 text-sm">
                    {{ $roleProfile->data['preferred_location'] ?? 'তথ্য নেই' }}
                </div>
            </div>

        </div>

    </div>


    {{-- Recent Applications --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 md:p-6">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

            <div>
                <h3 class="font-bold text-gray-800">
                    আমার সাম্প্রতিক আবেদন
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    অন্য বিনিয়োগকারীদের Offer-এ পাঠানো আবেদন
                </p>
            </div>

            <a href="{{ route('dashboard.modules.show', ['module' => 'seeking-investment-applications']) }}"
               class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">

                সব আবেদন দেখুন →

            </a>

        </div>


        @forelse(($recentApplications ?? collect()) as $application)

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-4 border-t border-gray-100">

                <div class="min-w-0">

                    <div class="font-semibold text-gray-800 text-sm">
                        {{ $application->investmentOffer?->title ?? 'বিনিয়োগ প্রস্তাব' }}
                    </div>

                    <div class="text-xs text-gray-500 mt-1">
                        আবেদন:
                        {{ $application->created_at?->format('d M Y') }}
                    </div>

                </div>


                @php
                    $statusLabels = [
                        'pending' => ['অপেক্ষমাণ', 'bg-amber-50 text-amber-700'],
                        'reviewed' => ['পর্যালোচিত', 'bg-blue-50 text-blue-700'],
                        'shortlisted' => ['সংক্ষিপ্ত তালিকায়', 'bg-purple-50 text-purple-700'],
                        'accepted' => ['গৃহীত', 'bg-emerald-50 text-emerald-700'],
                        'rejected' => ['প্রত্যাখ্যাত', 'bg-red-50 text-red-700'],
                    ];

                    $status = $statusLabels[$application->status]
                        ?? ['অজানা', 'bg-gray-100 text-gray-600'];
                @endphp

                <span class="inline-flex w-fit items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $status[1] }}">
                    {{ $status[0] }}
                </span>

            </div>

        @empty

            <div class="border-t border-gray-100 py-8 text-center">

                <div class="w-12 h-12 mx-auto rounded-full bg-gray-50 text-gray-400 flex items-center justify-center mb-3">
                    <i class="fa-regular fa-folder-open text-xl"></i>
                </div>

                <p class="text-sm font-medium text-gray-600">
                    এখনো কোনো বিনিয়োগের আবেদন করেননি।
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    বিনিয়োগকারীদের Offer থেকে আবেদন করতে পারবেন।
                </p>

            </div>

        @endforelse

    </div>

</div>
