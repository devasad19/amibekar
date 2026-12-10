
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

    {{-- Role Switcher --}}
    <div class="p-4 border-b border-gray-100">

        <form action="{{ route('dashboard.roles.switch') }}" method="POST">
            @csrf

            <label class="block text-xs font-semibold text-gray-500 mb-2">
                সক্রিয় প্রোফাইল
            </label>

            <select name="role_id"
                    onchange="this.form.submit()"
                    class="w-full rounded-xl border-gray-200 text-sm focus:ring-emerald-500 focus:border-emerald-500">

                @foreach(auth()->user()->activeRoles as $role)
                    <option value="{{ $role->id }}"
                        @selected($sidebarRole?->id === $role->id)>
                        {{ $role->name }}
                    </option>
                @endforeach

            </select>
        </form>

    </div>


    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-5 overflow-y-auto">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard.index')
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

                <a href="{{ route('dashboard.modules.show', ['module' => 'business-partnerships']) }}"
                   class="sidebar-link {{ request()->route('module') === 'business-partnerships' ? 'sidebar-active' : '' }}">
                    🤝 ব্যবসায়িক সহযোগিতা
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

                <a href="{{ route('dashboard.roles.setup', ['role' => 'investor']) }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.roles.setup') && request()->route('role')?->slug === 'investor' ? 'sidebar-active' : '' }}">
                    👤 বিনিয়োগকারীর প্রোফাইল
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-opportunities']) }}"
                   class="sidebar-link {{ request()->route('module') === 'investment-opportunities' ? 'sidebar-active' : '' }}">
                    📈 বিনিয়োগের সুযোগ
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-proposals']) }}"
                   class="sidebar-link {{ request()->route('module') === 'investment-proposals' ? 'sidebar-active' : '' }}">
                    📑 প্রস্তাবসমূহ
                </a>

                <a href="{{ route('dashboard.modules.show', ['module' => 'investment-partnerships']) }}"
                   class="sidebar-link {{ request()->route('module') === 'investment-partnerships' ? 'sidebar-active' : '' }}">
                    🤝 পার্টনারশিপ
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
