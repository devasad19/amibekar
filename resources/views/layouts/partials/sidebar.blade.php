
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
                $menuUrl = match($menu->slug) {

                    // Employer Profile
                    'employer-profile' => route(
                        'dashboard.roles.setup',
                        ['role' => 'employer']
                    ),

                    // Post New Job
                    'post-job' => route(
                        'dashboard.employer.jobs.create'
                    ),

                    // Manage Jobs
                    'manage-jobs' => route(
                        'dashboard.employer.jobs.index'
                    ),

                    // Other Dynamic Modules
                    default => route(
                        'dashboard.modules.show',
                        ['module' => $menu->slug]
                    ),
                };


                $isActive = match($menu->slug) {

                    'employer-profile' => request()->routeIs('dashboard.roles.setup'),

                    'post-job' => request()->routeIs('dashboard.employer.jobs.create')
                        || request()->routeIs('dashboard.employer.jobs.store'),

                    'manage-jobs' => request()->routeIs('dashboard.employer.jobs.index')
                        || request()->routeIs('dashboard.employer.jobs.edit')
                        || request()->routeIs('dashboard.employer.jobs.update')
                        || request()->routeIs('dashboard.employer.jobs.destroy'),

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
