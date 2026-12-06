
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-indigo-700 to-purple-700 p-6 md:p-8 text-white">
        <p class="text-indigo-100 text-sm">শেখার মাধ্যমে নিজেকে গড়ে তুলুন</p>
        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>
        <p class="text-indigo-100 mt-3 text-sm max-w-xl">
            নতুন দক্ষতা অর্জন করুন, প্রশিক্ষণে অংশ নিন এবং নিজের ক্যারিয়ারকে এগিয়ে নিন।
        </p>

        <a href="{{ route('dashboard.modules.show', ['module' => 'browse-courses']) }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-indigo-800 rounded-xl font-semibold text-sm">
            কোর্স খুঁজুন
        </a>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="book-open" class="text-indigo-600"></i>
            <p class="text-sm text-gray-500 mt-4">আমার কোর্স</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="graduation-cap" class="text-purple-600"></i>
            <p class="text-sm text-gray-500 mt-4">সম্পন্ন কোর্স</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="clock" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">চলমান কোর্স</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="award" class="text-green-600"></i>
            <p class="text-sm text-gray-500 mt-4">সার্টিফিকেট</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-bold text-lg">শিক্ষা ও প্রশিক্ষণ</h3>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <a href="{{ route('dashboard.modules.show', ['module' => 'browse-courses']) }}"
                   class="rounded-2xl bg-indigo-50 p-5">
                    <i data-lucide="book-open" class="text-indigo-700"></i>
                    <h4 class="font-semibold mt-4">কোর্স খুঁজুন</h4>
                    <p class="text-sm text-gray-500 mt-2">নিজের পছন্দের কোর্স বেছে নিন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-courses']) }}"
                   class="rounded-2xl bg-purple-50 p-5">
                    <i data-lucide="library" class="text-purple-700"></i>
                    <h4 class="font-semibold mt-4">আমার কোর্স</h4>
                    <p class="text-sm text-gray-500 mt-2">চলমান কোর্সগুলো দেখুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'skill-development']) }}"
                   class="rounded-2xl bg-blue-50 p-5">
                    <i data-lucide="brain" class="text-blue-700"></i>
                    <h4 class="font-semibold mt-4">দক্ষতা উন্নয়ন</h4>
                    <p class="text-sm text-gray-500 mt-2">নতুন দক্ষতা অর্জন করুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-certificates']) }}"
                   class="rounded-2xl bg-emerald-50 p-5">
                    <i data-lucide="award" class="text-emerald-700"></i>
                    <h4 class="font-semibold mt-4">আমার সার্টিফিকেট</h4>
                    <p class="text-sm text-gray-500 mt-2">অর্জিত সার্টিফিকেট দেখুন</p>
                </a>
            </div>
        </div>

        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6">
            <i data-lucide="target" class="w-8 h-8 text-indigo-700"></i>
            <h3 class="font-bold mt-4">আপনার শেখার লক্ষ্য</h3>
            <p class="text-sm text-gray-600 mt-2">
                আপনার আগ্রহ ও শেখার লক্ষ্য অনুযায়ী প্রোফাইল আপডেট করুন।
            </p>
            <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
               class="inline-block mt-4 text-indigo-700 font-semibold text-sm">
                তথ্য সম্পাদনা →
            </a>
        </div>

    </div>

</div>
