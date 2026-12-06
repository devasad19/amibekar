
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-violet-800 to-fuchsia-700 p-6 md:p-8 text-white">
        <p class="text-purple-100 text-sm">আপনার উদ্যোগ, আপনার সম্ভাবনা</p>
        <h2 class="text-2xl md:text-3xl font-bold mt-2">
            স্বাগতম, {{ $user->name }}!
        </h2>
        <p class="text-purple-100 mt-3 max-w-xl text-sm">
            আপনার ব্যবসাকে পরিচিত করুন, পণ্য ও সেবা তুলে ধরুন এবং নতুন ব্যবসায়িক সহযোগিতা খুঁজুন।
        </p>

        <a href="{{ route('dashboard.modules.show', ['module' => 'business-profile']) }}"
           class="inline-flex mt-5 px-5 py-3 bg-white text-violet-800 rounded-xl font-semibold text-sm">
            ব্যবসার প্রোফাইল
        </a>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="store" class="text-violet-600"></i>
            <p class="text-sm text-gray-500 mt-4">ব্যবসার প্রোফাইল</p>
            <h3 class="text-lg font-bold mt-1">পরিচিতি</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="package" class="text-blue-600"></i>
            <p class="text-sm text-gray-500 mt-4">পণ্য ও সেবা</p>
            <h3 class="text-lg font-bold mt-1">পরিচালনা</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="handshake" class="text-green-600"></i>
            <p class="text-sm text-gray-500 mt-4">ব্যবসায়িক সহযোগিতা</p>
            <h3 class="text-lg font-bold mt-1">অনুসন্ধান</h3>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <i data-lucide="trending-up" class="text-amber-600"></i>
            <p class="text-sm text-gray-500 mt-4">ব্যবসার সুযোগ</p>
            <h3 class="text-lg font-bold mt-1">আবিষ্কার করুন</h3>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white border rounded-2xl p-5 md:p-6">
            <h3 class="font-bold text-lg mb-5">ব্যবসা পরিচালনা</h3>

            <div class="grid sm:grid-cols-2 gap-4">

                <a href="{{ route('dashboard.modules.show', ['module' => 'business-profile']) }}"
                   class="border rounded-2xl p-5 hover:border-violet-400">
                    <i data-lucide="store" class="text-violet-600"></i>
                    <h4 class="font-semibold mt-4">ব্যবসার প্রোফাইল</h4>
                    <p class="text-sm text-gray-500 mt-2">ব্যবসার পরিচিতি তৈরি করুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'my-products']) }}"
                   class="border rounded-2xl p-5 hover:border-violet-400">
                    <i data-lucide="package" class="text-blue-600"></i>
                    <h4 class="font-semibold mt-4">পণ্য ও সেবা</h4>
                    <p class="text-sm text-gray-500 mt-2">আপনার পণ্য ও সেবা উপস্থাপন করুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'business-opportunities']) }}"
                   class="border rounded-2xl p-5 hover:border-violet-400">
                    <i data-lucide="lightbulb" class="text-amber-600"></i>
                    <h4 class="font-semibold mt-4">ব্যবসার সুযোগ</h4>
                    <p class="text-sm text-gray-500 mt-2">নতুন ব্যবসার সম্ভাবনা খুঁজুন</p>
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'business-partnerships']) }}"
                   class="border rounded-2xl p-5 hover:border-violet-400">
                    <i data-lucide="handshake" class="text-green-600"></i>
                    <h4 class="font-semibold mt-4">পার্টনারশিপ</h4>
                    <p class="text-sm text-gray-500 mt-2">ব্যবসায়িক অংশীদার খুঁজুন</p>
                </a>

            </div>
        </div>

        <div class="bg-violet-50 border border-violet-100 rounded-2xl p-6">
            <i data-lucide="rocket" class="w-8 h-8 text-violet-700"></i>
            <h3 class="font-bold mt-4">আপনার উদ্যোগ এগিয়ে নিন</h3>
            <p class="text-sm text-gray-600 mt-2">
                আপনার ব্যবসার বিস্তারিত তথ্য ও পণ্য নিয়মিত আপডেট করুন।
            </p>
            <a href="{{ route('dashboard.roles.setup', ['role' => $role->slug]) }}"
               class="inline-block mt-4 text-violet-700 font-semibold text-sm">
                প্রোফাইল সম্পাদনা →
            </a>
        </div>

    </div>

</div>
