
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-emerald-700 to-teal-600 p-6 md:p-8 text-white">
        <p class="text-emerald-100 text-sm">কাজের সুযোগ তৈরি করুন</p>
        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>
        <p class="text-emerald-100 mt-3 text-sm max-w-xl">
            আপনার দক্ষতা অনুযায়ী স্থানীয় ও অনলাইন কাজ খুঁজুন এবং নিজের কাজের অভিজ্ঞতা তৈরি করুন।
        </p>

        <a href="{{ route('dashboard.modules.show', ['module' => 'find-local-work']) }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-emerald-700 rounded-xl font-semibold text-sm">
            কাজ খুঁজুন
        </a>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="briefcase-business" class="text-emerald-600"></i>
            <p class="text-sm text-gray-500 mt-4">আবেদন করা কাজ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="hammer" class="text-blue-600"></i>
            <p class="text-sm text-gray-500 mt-4">চলমান কাজ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="check-circle" class="text-green-600"></i>
            <p class="text-sm text-gray-500 mt-4">সম্পন্ন কাজ</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="wallet" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">মোট আয়</p>
            <h3 class="text-2xl font-bold mt-1">—</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <h3 class="font-bold text-lg mb-5">কাজের ব্যবস্থাপনা</h3>

            <div class="grid sm:grid-cols-2 gap-4">
                <a href="{{ route('dashboard.modules.show', ['module' => 'find-local-work']) }}"
                   class="border rounded-2xl p-5 hover:border-emerald-400">
                    <i data-lucide="map-pin" class="text-emerald-600"></i>
                    <h4 class="font-semibold mt-4">স্থানীয় কাজ খুঁজুন</h4>
                    <p class="text-sm text-gray-500 mt-2">নিজের এলাকার কাজ খুঁজুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'online-work']) }}"
                   class="border rounded-2xl p-5 hover:border-emerald-400">
                    <i data-lucide="globe" class="text-blue-600"></i>
                    <h4 class="font-semibold mt-4">অনলাইন কাজ</h4>
                    <p class="text-sm text-gray-500 mt-2">অনলাইনে কাজের সুযোগ খুঁজুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-work-applications']) }}"
                   class="border rounded-2xl p-5 hover:border-emerald-400">
                    <i data-lucide="send" class="text-purple-600"></i>
                    <h4 class="font-semibold mt-4">আমার আবেদন</h4>
                    <p class="text-sm text-gray-500 mt-2">কাজের আবেদনের অবস্থা দেখুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'work-history']) }}"
                   class="border rounded-2xl p-5 hover:border-emerald-400">
                    <i data-lucide="history" class="text-amber-600"></i>
                    <h4 class="font-semibold mt-4">কাজের ইতিহাস</h4>
                    <p class="text-sm text-gray-500 mt-2">আগের কাজের বিবরণ দেখুন</p>
                </a>
            </div>
        </div>

        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6">
            <i data-lucide="user-round-check" class="text-emerald-700 w-8 h-8"></i>
            <h3 class="font-bold mt-4">দক্ষতার পরিচিতি</h3>
            <p class="text-sm text-gray-600 mt-2">
                আপনার পেশা, দক্ষতা ও কাজের অভিজ্ঞতা আপডেট রাখুন।
            </p>
            <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
               class="inline-block mt-4 font-semibold text-emerald-700 text-sm">
                প্রোফাইল সম্পাদনা →
            </a>
        </div>

    </div>

</div>
