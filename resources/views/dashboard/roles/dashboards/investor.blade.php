
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 to-green-800 p-6 md:p-8 text-white">
        <p class="text-emerald-200 text-sm">বিনিয়োগ ও অংশীদারিত্ব</p>
        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>
        <p class="text-emerald-100 mt-3 text-sm max-w-xl">
            সম্ভাবনাময় ব্যবসায় বিনিয়োগের সুযোগ খুঁজুন এবং উপযুক্ত উদ্যোক্তার সঙ্গে অংশীদারিত্ব গড়ে তুলুন।
        </p>

        <a href="{{ route('dashboard.modules.show', ['module' => 'investment-opportunities']) }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-emerald-900 rounded-xl font-semibold text-sm">
            বিনিয়োগের সুযোগ দেখুন
        </a>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="search" class="text-emerald-700"></i>
            <p class="text-sm text-gray-500 mt-4">সুযোগ অনুসন্ধান</p>
            <h3 class="text-lg font-bold mt-1">বিনিয়োগ</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="file-text" class="text-blue-600"></i>
            <p class="text-sm text-gray-500 mt-4">বিনিয়োগ প্রস্তাব</p>
            <h3 class="text-lg font-bold mt-1">পর্যালোচনা</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="handshake" class="text-purple-600"></i>
            <p class="text-sm text-gray-500 mt-4">পার্টনারশিপ</p>
            <h3 class="text-lg font-bold mt-1">পরিচালনা</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="wallet" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">বিনিয়োগ বাজেট</p>
            <h3 class="text-lg font-bold mt-1">নির্ধারণ</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <h3 class="font-bold text-lg mb-5">বিনিয়োগ ব্যবস্থাপনা</h3>

            <div class="space-y-3">
                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-opportunities']) }}"
                   class="flex gap-4 items-center p-4 bg-emerald-50 rounded-xl">
                    <i data-lucide="search" class="text-emerald-700"></i>
                    <div>
                        <h4 class="font-semibold">বিনিয়োগের সুযোগ</h4>
                        <p class="text-xs text-gray-500 mt-1">বিভিন্ন ব্যবসায়িক উদ্যোগ দেখুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-proposals']) }}"
                   class="flex gap-4 items-center p-4 bg-gray-50 rounded-xl">
                    <i data-lucide="file-text" class="text-blue-700"></i>
                    <div>
                        <h4 class="font-semibold">বিনিয়োগ প্রস্তাব</h4>
                        <p class="text-xs text-gray-500 mt-1">প্রস্তাব পাঠান ও পর্যালোচনা করুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-partnerships']) }}"
                   class="flex gap-4 items-center p-4 bg-gray-50 rounded-xl">
                    <i data-lucide="handshake" class="text-purple-700"></i>
                    <div>
                        <h4 class="font-semibold">অংশীদারিত্ব</h4>
                        <p class="text-xs text-gray-500 mt-1">ব্যবসায়িক অংশীদারিত্ব পরিচালনা করুন</p>
                    </div>
                    <i data-lucide="chevron-right" class="ml-auto"></i>
                </a>
            </div>
        </div>

        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6">
            <i data-lucide="shield-check" class="w-8 h-8 text-emerald-700"></i>
            <h3 class="font-bold mt-4">বিনিয়োগ পছন্দ</h3>
            <p class="text-sm text-gray-600 mt-2">
                আপনার বিনিয়োগের খাত, বাজেট ও পদ্ধতি নির্ধারণ করুন।
            </p>
            <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
               class="inline-block mt-4 text-emerald-800 font-semibold text-sm">
                তথ্য সম্পাদনা →
            </a>
        </div>

    </div>

</div>
