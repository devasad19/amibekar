
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-cyan-800 to-teal-700 p-6 md:p-8 text-white">
        <p class="text-cyan-100 text-sm">জ্ঞান ছড়িয়ে দিন, দক্ষতা তৈরি করুন</p>
        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>
        <p class="text-cyan-100 mt-3 text-sm max-w-xl">
            আপনার দক্ষতা অন্যদের শেখান, প্রশিক্ষণ পরিচালনা করুন এবং নতুন শিক্ষার্থীদের সঙ্গে যুক্ত হোন।
        </p>

        <a href="{{ route('dashboard.modules.show', ['module' => 'create-training']) }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-teal-800 rounded-xl font-semibold text-sm">
            নতুন প্রশিক্ষণ তৈরি করুন
        </a>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="presentation" class="text-teal-600"></i>
            <p class="text-sm text-gray-500 mt-4">মোট প্রশিক্ষণ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="users" class="text-blue-600"></i>
            <p class="text-sm text-gray-500 mt-4">শিক্ষার্থী</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="book-check" class="text-green-600"></i>
            <p class="text-sm text-gray-500 mt-4">সম্পন্ন প্রশিক্ষণ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="calendar-days" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">আসন্ন প্রশিক্ষণ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <h3 class="font-bold text-lg mb-5">প্রশিক্ষণ পরিচালনা</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <a href="{{ route('dashboard.modules.show', ['module' => 'create-training']) }}"
                   class="border rounded-2xl p-5 hover:border-teal-400">
                    <i data-lucide="plus-circle" class="text-teal-600"></i>
                    <h4 class="font-semibold mt-4">নতুন প্রশিক্ষণ</h4>
                    <p class="text-sm text-gray-500 mt-2">নতুন কোর্স বা প্রশিক্ষণ তৈরি করুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-trainings']) }}"
                   class="border rounded-2xl p-5 hover:border-teal-400">
                    <i data-lucide="library" class="text-blue-600"></i>
                    <h4 class="font-semibold mt-4">আমার প্রশিক্ষণ</h4>
                    <p class="text-sm text-gray-500 mt-2">প্রশিক্ষণগুলো পরিচালনা করুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-students']) }}"
                   class="border rounded-2xl p-5 hover:border-teal-400">
                    <i data-lucide="users" class="text-purple-600"></i>
                    <h4 class="font-semibold mt-4">শিক্ষার্থী</h4>
                    <p class="text-sm text-gray-500 mt-2">শিক্ষার্থীদের তথ্য দেখুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'training-schedule']) }}"
                   class="border rounded-2xl p-5 hover:border-teal-400">
                    <i data-lucide="calendar" class="text-amber-600"></i>
                    <h4 class="font-semibold mt-4">প্রশিক্ষণ সূচি</h4>
                    <p class="text-sm text-gray-500 mt-2">প্রশিক্ষণের সময়সূচি পরিচালনা করুন</p>
                </a>
            </div>
        </div>

        <div class="bg-teal-50 border border-teal-100 rounded-2xl p-6">
            <i data-lucide="graduation-cap" class="w-8 h-8 text-teal-700"></i>
            <h3 class="font-bold mt-4">প্রশিক্ষক পরিচিতি</h3>
            <p class="text-sm text-gray-600 mt-2">
                আপনার দক্ষতা, অভিজ্ঞতা ও প্রশিক্ষণের বিষয়গুলো হালনাগাদ রাখুন।
            </p>
            <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
               class="inline-block mt-4 text-teal-800 font-semibold text-sm">
                প্রোফাইল সম্পাদনা →
            </a>
        </div>

    </div>

</div>
