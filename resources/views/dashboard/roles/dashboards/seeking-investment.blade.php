
<div class="space-y-6">

    {{-- Welcome --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">

        <h2 class="text-xl font-bold text-gray-800">
            স্বাগতম, {{ $user->name }}!
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            আপনার ব্যবসা বা উদ্যোগের জন্য বিনিয়োগ খোঁজা,
            আবেদন পরিচালনা এবং বিনিয়োগকারীদের প্রস্তাব
            গ্রহণের কার্যক্রম এখান থেকে পরিচালনা করুন।
        </p>

    </div>

    {{-- Profile Summary --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">

        <h3 class="font-bold text-gray-800 mb-4">
            বিনিয়োগ প্রত্যাশীর প্রোফাইল
        </h3>

        <div class="space-y-3 text-sm">

            <div>
                <span class="text-gray-500">ব্যবসার পর্যায়:</span>

                <span class="font-medium text-gray-800">
                    {{ $roleProfile->data['business_stage'] ?? 'তথ্য নেই' }}
                </span>
            </div>

            <div>
                <span class="text-gray-500">বিনিয়োগের ধরন:</span>

                <span class="font-medium text-gray-800">
                    {{ $roleProfile->data['investment_model'] ?? 'তথ্য নেই' }}
                </span>
            </div>

            <div>
                <span class="text-gray-500">অবস্থান:</span>

                <span class="font-medium text-gray-800">
                    {{ $roleProfile->data['preferred_location'] ?? 'তথ্য নেই' }}
                </span>
            </div>

        </div>

        <a href="{{ route('dashboard.roles.setup', ['role' => 'seeking-investment']) }}"
           class="inline-block mt-5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">

            প্রোফাইল সম্পাদনা করুন →

        </a>

    </div>

</div>
