
<aside class="w-72 min-h-screen bg-white border-r border-gray-200 flex flex-col">

    {{-- Brand --}}
    <div class="px-6 py-5 border-b border-gray-100">
        <a href="{{ route('dashboard.index') }}"
           class="text-2xl font-bold text-emerald-600">
            Amibekar
        </a>

        <p class="text-xs text-gray-500 mt-1">
            {{ $sidebarRole?->name ?? 'ড্যাশবোর্ড' }}
        </p>
    </div>





 {{-- All Available Roles --}}
<div class="p-4 border-b border-gray-100">

    <a href="{{ route('dashboard.roles.index') }}"
       class="group flex items-center gap-3 p-3 rounded-xl border transition-all duration-200
       {{ request()->routeIs('dashboard.roles.index')
            ? 'bg-emerald-50 border-emerald-300 text-emerald-700 shadow-sm'
            : 'bg-gradient-to-r from-emerald-50 to-teal-50 border-emerald-100 text-gray-700 hover:border-emerald-300 hover:shadow-sm' }}">

        {{-- Icon --}}
        <div class="flex items-center justify-center w-11 h-11 rounded-xl
            {{ request()->routeIs('dashboard.roles.index')
                ? 'bg-emerald-600 text-white'
                : 'bg-white text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white' }}
            transition-all duration-200">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 11-8 0 4 4 0 018 0zm8 4a4 4 0 10-3-6.87" />
            </svg>
        </div>

        {{-- Text --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold">
                    সকল প্রোফাইল
                </span>

              
            </div>

            <p class="text-xs mt-1
                {{ request()->routeIs('dashboard.roles.index')
                    ? 'text-emerald-600'
                    : 'text-gray-500' }}">
                সব ভূমিকা দেখুন ও যুক্ত করুন
            </p>
        </div>

        {{-- Arrow --}}
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-4 h-4 flex-shrink-0 transition-transform group-hover:translate-x-1"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9 5l7 7-7 7" />
        </svg>

    </a>

</div>




    {{-- Role Switcher --}}
    <div class="p-4 border-b border-gray-100">
 



<form id="roleSwitchForm"
      action="{{ route('dashboard.roles.switch') }}"
      method="POST">

    @csrf

    <select id="roleSwitcher"
            name="role_id"
            aria-label="সক্রিয় প্রোফাইল পরিবর্তন"
            class="w-full rounded-xl border-gray-500 text-sm focus:ring-emerald-500 focus:border-emerald-500 ">

        @foreach($activeRoles as $role)

            <option value="{{ $role->id }}"
                @selected($currentRole?->id === $role->id)>

                {{ $role->name }}

            </option>

        @endforeach

    </select>

</form>





    </div>


    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-5 overflow-y-auto">


@php
    $roleSlug = $sidebarRole?->slug;
@endphp

{{-- Role Specific Dashboard --}}
<a href="{{ $sidebarRole
        ? route('dashboard.roles.show', ['role' => $sidebarRole->slug])
        : route('dashboard.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium
   {{ request()->routeIs('dashboard.roles.show')
        ? 'bg-emerald-50 text-emerald-700'
        : 'text-gray-600 hover:bg-gray-50' }}">

    <span>⌂</span>
    <span>ড্যাশবোর্ড</span>

</a>


        @php
            $roleSlug = $sidebarRole?->slug;
        @endphp


        {{-- ================================================= --}}
        {{-- JOB SEEKER --}}
        {{-- ================================================= --}}

        @if($roleSlug === 'job-seeker')

            <div class="space-y-2">

                <div class="px-4 text-xs font-bold text-gray-400">
                    চাকরি ব্যবস্থাপনা
                </div>

                <a href="{{ route('dashboard.roles.setup', ['role' => 'job-seeker']) }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'job-seeker' ? 'sidebar-active' : '' }}">
                    👤 আমার প্রোফাইল
                </a>

                <a href="{{ route('dashboard.job-seeker.cv-builder.index') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.job-seeker.cv-builder.*') ? 'sidebar-active' : '' }}">
                    📄 CV তৈরি ও পরিচালনা
                </a>

                <a href="{{ url('/jobs') }}"
                   class="sidebar-link {{ request()->is('jobs') || request()->is('jobs/*') ? 'sidebar-active' : '' }}">
                    🔎 চাকরি খুঁজুন
                </a>

                <a href="{{ route('dashboard.job-seeker.applications.index') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.job-seeker.applications.*') ? 'sidebar-active' : '' }}">
                    📨 আমার আবেদনসমূহ
                </a>

            </div>


        {{-- ================================================= --}}
        {{-- WORKER --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'worker')


<div class="space-y-2">

    <div class="px-4 text-xs font-bold text-gray-400">
        স্থানীয় কাজ ও সেবা
    </div>

    {{-- Profile --}}
    <a href="{{ route('dashboard.roles.setup', ['role' => 'worker']) }}"
       class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'worker' ? 'sidebar-active' : '' }}">
        👤 আমার প্রোফাইল
    </a>

    {{-- Dashboard --}}
    <a href="{{ route('dashboard.worker.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.worker.index') ? 'sidebar-active' : '' }}">
        📊 ড্যাশবোর্ড
    </a>

    {{-- Find Work --}}
    <a href="{{ route('dashboard.worker.works.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.worker.works.index', 'dashboard.worker.works.show') ? 'sidebar-active' : '' }}">
        🔎 কাজ খুঁজুন
    </a>

    {{-- Post Work --}}
    <a href="{{ route('dashboard.worker.works.create') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.worker.works.create') ? 'sidebar-active' : '' }}">
        ➕ নতুন কাজ পোস্ট
    </a>

    {{-- My Posted Works --}}
    <a href="{{ route('dashboard.worker.my-works.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.worker.my-works.*') ? 'sidebar-active' : '' }}">
        🧰 আমার পোস্ট করা কাজ
    </a>

    {{-- Applications --}}
    <a href="{{ route('dashboard.worker.applications.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.worker.applications.*') ? 'sidebar-active' : '' }}">
        📨 আমার আবেদন
    </a>

</div>



        {{-- ================================================= --}}
        {{-- EMPLOYER --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'employer')

            <div class="space-y-2">

                <div class="px-4 text-xs font-bold text-gray-400">
                    নিয়োগ ব্যবস্থাপনা
                </div>

                <a href="{{ route('dashboard.roles.setup', ['role' => 'employer']) }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'employer' ? 'sidebar-active' : '' }}">
                    🏢 প্রতিষ্ঠানের প্রোফাইল
                </a>

                <a href="{{ route('dashboard.employer.jobs.create') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.employer.jobs.create') || request()->routeIs('dashboard.employer.jobs.store') ? 'sidebar-active' : '' }}">
                    ➕ নতুন চাকরি প্রকাশ
                </a>

                <a href="{{ route('dashboard.employer.jobs.index') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.employer.jobs.index') || request()->routeIs('dashboard.employer.jobs.edit') || request()->routeIs('dashboard.employer.jobs.update') || request()->routeIs('dashboard.employer.jobs.destroy') ? 'sidebar-active' : '' }}">
                    💼 চাকরি পরিচালনা
                </a>

                <a href="{{ route('dashboard.employer.applicants.index') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.employer.applicants.*') || request()->routeIs('dashboard.employer.jobs.applicants.*') ? 'sidebar-active' : '' }}">
                    👥 আবেদনকারী
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'find-candidates']) }}"
                   class="sidebar-link {{ request()->route('module') === 'find-candidates' ? 'sidebar-active' : '' }}">
                    🔎 প্রার্থী খুঁজুন
                </a>

            </div>


        {{-- ================================================= --}}
        {{-- ENTREPRENEUR --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'entrepreneur')

            <div class="space-y-2">

                <div class="px-4 text-xs font-bold text-gray-400">
                    ব্যবসা ব্যবস্থাপনা
                </div>
<a href="{{ route('dashboard.roles.show', ['role' => 'entrepreneur']) }}"
   class="sidebar-link {{ request()->routeIs('dashboard.roles.show') && request()->route('role')?->slug === 'entrepreneur' ? 'sidebar-active' : '' }}">
    🏠 ড্যাশবোর্ড
</a>


                <a href="{{ route('dashboard.roles.setup', ['role' => 'entrepreneur']) }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'entrepreneur' ? 'sidebar-active' : '' }}">
                    🏪 ব্যবসার প্রোফাইল
                </a>

<a href="{{ route('dashboard.entrepreneur.products.index') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.entrepreneur.products.*') ? 'sidebar-active' : '' }}">
    📦 আমার পণ্য ও সেবা
</a>

<a href="{{ route('dashboard.entrepreneur.opportunities.index') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.entrepreneur.opportunities.*') ? 'sidebar-active' : '' }}">
    <span>💡</span>
    <span>ব্যবসার সুযোগ</span>
</a>

<a href="{{ route('dashboard.entrepreneur.partnerships.index') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.entrepreneur.partnerships.*') ? 'sidebar-active' : '' }}">
    <span>🤝</span>
    <span>ব্যবসায়িক সহযোগিতা</span>
</a>


{{-- আমার আবেদন --}}
<a href="{{ route('dashboard.entrepreneur.my-applications.index') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.entrepreneur.my-applications.*') ? 'sidebar-active' : '' }}">
    <span>📨</span>
    <span>আমার আবেদন</span>
</a>

            </div>


        {{-- ================================================= --}}
        {{-- INVESTOR --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'investor')
 
<div class="space-y-2">

    <div class="px-4 text-xs font-bold text-gray-400">
        বিনিয়োগ ব্যবস্থাপনা
    </div>

    {{-- Investor Profile --}}
    <a href="{{ route('dashboard.roles.setup', ['role' => 'investor']) }}"
       class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'investor' ? 'sidebar-active' : '' }}">
        👤 বিনিয়োগকারীর প্রোফাইল
    </a>

    {{-- Publish Investment Offer --}}
    <a href="{{ route('dashboard.investor.investment-offers.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.investor.investment-offers.*') ? 'sidebar-active' : '' }}">
        📢 বিনিয়োগের প্রস্তাব প্রকাশ
    </a>

    {{-- Received Proposals --}}
    <a href="{{ route('dashboard.investor.received-investment-proposals.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.investor.received-investment-proposals.*') ? 'sidebar-active' : '' }}">
        📥 বিনিয়োগ প্রত্যাশীদের প্রস্তাবসমূহ
    </a>

    {{-- My Offers --}}
    <a href="{{ route('dashboard.investor.my-investment-offers.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.investor.my-investment-offers.*') ? 'sidebar-active' : '' }}">
        📤 আমার বিনিয়োগ অফার
    </a>

</div>





        {{-- ================================================= --}}
        {{-- seeking-investment --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'seeking-investment')
 <div class="space-y-2">

    <div class="px-4 pt-4 pb-2 text-xs font-bold uppercase tracking-wider text-gray-400">
        বিনিয়োগ ব্যবস্থাপনা
    </div>

    {{-- বিনিয়োগ প্রত্যাশীর প্রোফাইল --}}
    <a href="{{ route('dashboard.roles.setup', ['role' => 'seeking-investment']) }}"
       class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && (request()->route('role')?->slug ?? request()->route('role')) === 'seeking-investment' ? 'sidebar-active' : '' }}">
        <i class="fa-regular fa-user w-5"></i>
        <span>বিনিয়োগ প্রত্যাশীর প্রোফাইল</span>
    </a>

    {{-- বিনিয়োগের আবেদন প্রকাশ --}}
    <a href="{{ route('dashboard.seeking-investment.requests.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.seeking-investment.requests.*') ? 'sidebar-active' : '' }}">
        <i class="fa-solid fa-bullhorn w-5"></i>
        <span>বিনিয়োগের আবেদন প্রকাশ</span>
    </a>

    {{-- প্রাপ্ত প্রস্তাবসমূহ --}}
    <a href="{{ route('dashboard.seeking-investment.proposals.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.seeking-investment.proposals.*') ? 'sidebar-active' : '' }}">
        <i class="fa-regular fa-handshake w-5"></i>
        <span>প্রাপ্ত প্রস্তাবসমূহ</span>
    </a>

    {{-- আমার আবেদন --}}
    <a href="{{ route('dashboard.seeking-investment.applications.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.seeking-investment.applications.*') ? 'sidebar-active' : '' }}">
        <i class="fa-regular fa-paper-plane w-5"></i>
        <span>আমার আবেদন</span>
    </a>

</div>


        {{-- ================================================= --}}
        {{-- LEARNER --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'learner')

<div class="space-y-2">

    <div class="px-4 text-xs font-bold text-gray-400">
        শিক্ষা ব্যবস্থাপনা
    </div>

    <a href="{{ route('dashboard.roles.setup', ['role' => 'learner']) }}"
       class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'learner' ? 'sidebar-active' : '' }}">
        👤 শিক্ষার্থীর প্রোফাইল
    </a>

    <a href="{{ route('dashboard.learner.courses.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.learner.courses.*') ? 'sidebar-active' : '' }}">
        📚 কোর্স খুঁজুন
    </a>

    <a href="{{ route('dashboard.learner.learning.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.learner.learning.*') ? 'sidebar-active' : '' }}">
        🎓 আমার শেখা
    </a>

    <a href="{{ route('dashboard.learner.certificates.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.learner.certificates.*') ? 'sidebar-active' : '' }}">
        📜 সার্টিফিকেট
    </a>

</div>


        {{-- ================================================= --}}
        {{-- TRAINER --}}
        {{-- ================================================= --}}

        @elseif($roleSlug === 'trainer')

<div class="space-y-2">

    <div class="px-4 text-xs font-bold text-gray-400">
        প্রশিক্ষণ ব্যবস্থাপনা
    </div>

    <a href="{{ route('dashboard.roles.setup', ['role' => 'trainer']) }}"
       class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'trainer' ? 'sidebar-active' : '' }}">
        👤 প্রশিক্ষকের প্রোফাইল
    </a>

    <a href="{{ route('dashboard.trainer.courses.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.trainer.courses.index', 'dashboard.trainer.courses.edit') ? 'sidebar-active' : '' }}">
        📚 আমার কোর্স
    </a>

    <a href="{{ route('dashboard.trainer.courses.create') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.trainer.courses.create') ? 'sidebar-active' : '' }}">
        ➕ নতুন কোর্স তৈরি
    </a>

    <a href="{{ route('dashboard.trainer.students.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.trainer.students.*') ? 'sidebar-active' : '' }}">
        👥 আমার শিক্ষার্থীরা
    </a>
<a href="{{ route('dashboard.trainer.payments.index') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.trainer.payments.*') ? 'sidebar-active' : '' }}">
    <span>💳</span>
    <span>পেমেন্ট যাচাই</span>
</a>

<a href="{{ route('dashboard.trainer.payment-settings.edit') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.trainer.payment-settings.*') ? 'sidebar-active' : '' }}">
    <span>💳</span>
    <span>পেমেন্ট সেটিংস</span>
</a>
</div>

        @endif

    </nav>


    {{-- Footer --}}
    <div class="p-4 border-t border-gray-100">

        <a href="{{ route('dashboard.roles.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-gray-600 hover:bg-gray-50">

            <span>⚙</span>
            <span>প্রোফাইল ও Role পরিচালনা</span>

        </a>

    </div>

</aside>


{{-- Sidebar Styles --}}
<style>
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        color: #4b5563;
        transition: all .2s ease;
    }

    .sidebar-link:hover {
        background: #f9fafb;
        color: #047857;
    }

    .sidebar-link.sidebar-active {
        background: #ecfdf5;
        color: #047857;
        font-weight: 600;
    }
</style>
