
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

        <form action="{{ route('dashboard.roles.switch') }}"
              method="POST">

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

        <a href="{{ route('dashboard.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard.index')
                ? 'bg-emerald-50 text-emerald-700'
                : 'text-gray-600 hover:bg-gray-50' }}">

            <span>⌂</span>
            <span>ড্যাশবোর্ড</span>
        </a>


@foreach($sidebarGroups as $group)

    <div class="space-y-2">

        <div class="px-4 text-xs font-bold text-gray-400 uppercase">
            {{ $group->name }}
        </div>

        @foreach($group->visibleChildren as $menu)

          
@php
    $roleSlug = $sidebarRole?->slug;

    $menuUrl = match($menu->slug) {

        // Job Seeker
        'profile' => route('dashboard.roles.setup', ['role' => 'job-seeker']),
        'cv-builder' => route('dashboard.job-seeker.cv-builder.index'),
        'find-jobs' => url('/jobs'),
        'applications' => route('dashboard.job-seeker.applications.index'),

        // Worker
        'worker-profile' => route('dashboard.roles.setup', ['role' => 'worker']),
        'find-work' => route('dashboard.modules.show', ['module' => 'find-work']),
        'my-work' => route('dashboard.modules.show', ['module' => 'my-work']),
        'work-applications' => route('dashboard.modules.show', ['module' => 'work-applications']),

        // Employer
        'employer-profile' => route('dashboard.roles.setup', ['role' => 'employer']),
        'post-job' => route('dashboard.employer.jobs.create'),
        'manage-jobs' => route('dashboard.employer.jobs.index'),
        'applicants' => route('dashboard.modules.show', ['module' => 'applicants']),
        'find-candidates' => route('dashboard.modules.show', ['module' => 'find-candidates']),

        // Entrepreneur
        'entrepreneur-profile' => route('dashboard.roles.setup', ['role' => 'entrepreneur']),

        // Investor
        'investor-profile' => route('dashboard.roles.setup', ['role' => 'investor']),

        // Learner
        'learner-profile' => route('dashboard.roles.setup', ['role' => 'learner']),

        // Trainer
        'trainer-profile' => route('dashboard.roles.setup', ['role' => 'trainer']),

        // Other modules
        default => route('dashboard.modules.show', ['module' => $menu->slug]),
    };


    $isActive = match($menu->slug) {

        // Job Seeker
        'profile' => $roleSlug === 'job-seeker'
            && request()->routeIs('dashboard.roles.setup'),

        'cv-builder' => request()->route('module') === 'cv-builder',

        'find-jobs' => request()->is('jobs')
            || request()->is('jobs/*'),

        'applications' => request()->routeIs('dashboard.job-seeker.applications.*'),

        // Worker
        'worker-profile' => $roleSlug === 'worker'
            && request()->routeIs('dashboard.roles.setup'),

        // Employer
        'employer-profile' => $roleSlug === 'employer'
            && request()->routeIs('dashboard.roles.setup'),

        'post-job' => request()->routeIs('dashboard.employer.jobs.create')
            || request()->routeIs('dashboard.employer.jobs.store'),

        'manage-jobs' => request()->routeIs('dashboard.employer.jobs.index')
            || request()->routeIs('dashboard.employer.jobs.edit')
            || request()->routeIs('dashboard.employer.jobs.update')
            || request()->routeIs('dashboard.employer.jobs.destroy'),

        // Other Role Profiles
        'entrepreneur-profile' => $roleSlug === 'entrepreneur'
            && request()->routeIs('dashboard.roles.setup'),

        'investor-profile' => $roleSlug === 'investor'
            && request()->routeIs('dashboard.roles.setup'),

        'learner-profile' => $roleSlug === 'learner'
            && request()->routeIs('dashboard.roles.setup'),

        'trainer-profile' => $roleSlug === 'trainer'
            && request()->routeIs('dashboard.roles.setup'),

        default => request()->route('module') === $menu->slug,
    };
@endphp

<a href="{{ $menuUrl }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition
   {{ $isActive
        ? 'bg-emerald-50 text-emerald-700 font-semibold'
        : 'text-gray-600 hover:bg-gray-50' }}">

    <span class="w-5 text-center">
        {{ $menu->icon }}
    </span>

    <span>{{ $menu->name }}</span>

</a>


        @endforeach

    </div>

@endforeach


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
