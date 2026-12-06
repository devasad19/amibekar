
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-slate-900 to-blue-800 p-6 md:p-8 text-white">
        <p class="text-blue-200 text-sm">নিয়োগ ব্যবস্থাপনা</p>

        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>

        <p class="text-blue-100 mt-3 text-sm max-w-xl">
            যোগ্য প্রার্থী খুঁজুন, চাকরির বিজ্ঞপ্তি প্রকাশ করুন এবং নিয়োগ কার্যক্রম পরিচালনা করুন।
        </p>

        <a href="{{ route('dashboard.employer.jobs.create') }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-blue-800 rounded-xl font-semibold text-sm">
            + নতুন চাকরি প্রকাশ
        </a>
    </div>


    {{-- Statistics --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="briefcase" class="text-blue-600"></i>
            <p class="text-sm text-gray-500 mt-4">প্রকাশিত চাকরি</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="users" class="text-purple-600"></i>
            <p class="text-sm text-gray-500 mt-4">মোট আবেদনকারী</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="user-check" class="text-green-600"></i>
            <p class="text-sm text-gray-500 mt-4">নির্বাচিত প্রার্থী</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="calendar-clock" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">অপেক্ষমাণ আবেদন</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

    </div>


    {{-- Recruitment Activities --}}
    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">

            <h3 class="font-bold text-lg mb-5">নিয়োগ কার্যক্রম</h3>

            <div class="grid sm:grid-cols-2 gap-4">

                {{-- Create Job --}}
                <a href="{{ route('dashboard.employer.jobs.create') }}"
                   class="p-5 rounded-2xl bg-blue-50 hover:bg-blue-100 transition">

                    <i data-lucide="plus-circle" class="text-blue-700"></i>

                    <h4 class="font-semibold mt-4">চাকরি প্রকাশ</h4>

                    <p class="text-sm text-gray-600 mt-2">
                        নতুন নিয়োগ বিজ্ঞপ্তি তৈরি করুন
                    </p>
                </a>


                {{-- Manage Jobs --}}
                <a href="{{ route('dashboard.employer.jobs.index') }}"
                   class="p-5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 transition">

                    <i data-lucide="clipboard-list" class="text-indigo-700"></i>

                    <h4 class="font-semibold mt-4">চাকরি পরিচালনা</h4>

                    <p class="text-sm text-gray-600 mt-2">
                        প্রকাশিত চাকরি সম্পাদনা করুন
                    </p>
                </a>


                {{-- Applicants: Route not created yet --}}
                <div class="p-5 rounded-2xl bg-purple-50 opacity-70">

                    <i data-lucide="users" class="text-purple-700"></i>

                    <h4 class="font-semibold mt-4">আবেদনকারী</h4>

                    <p class="text-sm text-gray-600 mt-2">
                        চাকরির আবেদন পর্যালোচনা করুন
                    </p>

                    <span class="inline-block mt-3 text-xs text-purple-700">
                        শীঘ্রই আসছে
                    </span>
                </div>


                {{-- Find Candidates: Route not created yet --}}
                <div class="p-5 rounded-2xl bg-emerald-50 opacity-70">

                    <i data-lucide="search" class="text-emerald-700"></i>

                    <h4 class="font-semibold mt-4">প্রার্থী খুঁজুন</h4>

                    <p class="text-sm text-gray-600 mt-2">
                        যোগ্য চাকরিপ্রার্থী অনুসন্ধান করুন
                    </p>

                    <span class="inline-block mt-3 text-xs text-emerald-700">
                        শীঘ্রই আসছে
                    </span>
                </div>

            </div>
        </div>


        {{-- Organization Profile --}}
        <div class="bg-white border rounded-2xl p-5 md:p-6">

            <h3 class="font-bold text-lg">প্রতিষ্ঠানের প্রোফাইল</h3>

            <div class="mt-4 p-4 bg-slate-50 rounded-xl">

                <i data-lucide="building-2" class="text-blue-700 w-8 h-8"></i>

                <p class="font-semibold mt-3">প্রতিষ্ঠানের তথ্য</p>

                <p class="text-sm text-gray-500 mt-2">
                    প্রতিষ্ঠানের পরিচিতি ও যোগাযোগের তথ্য হালনাগাদ রাখুন।
                </p>

                <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
                   class="inline-block mt-4 text-blue-700 font-semibold text-sm">
                    প্রোফাইল সম্পাদনা →
                </a>

            </div>
        </div>

    </div>

</div>
