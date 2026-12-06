
@extends('layouts.dashboard')

@section('title', 'My Profile')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            My Profile
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Manage your personal and professional information.
        </p>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4">
            {{ session('success') }}
        </div>
    @endif


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Profile Completion --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-5">

        <div class="flex justify-between items-center mb-3">

            <h3 class="font-semibold text-gray-800">
                Profile Completion
            </h3>

            <span class="text-emerald-600 font-bold">
                {{ $percentage }}%
            </span>

        </div>

        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">

            <div class="h-full bg-emerald-500 rounded-full"
                 style="width: {{ $percentage }}%">
            </div>

        </div>

        <p class="text-xs text-gray-500 mt-2">
            Complete your profile to improve your opportunities.
        </p>

    </div>


    {{-- Profile Form --}}
    <form action="{{ route('dashboard.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')


        {{-- Personal Information --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7">

            <h2 class="text-lg font-bold text-gray-800 mb-6">
                Personal Information
            </h2>


            {{-- Profile Photo --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-5 mb-7">

                <div class="w-20 h-20 rounded-full bg-gray-100 border border-gray-200 overflow-hidden flex items-center justify-center shrink-0">

                    @if($profile?->photo)

                        <img src="{{ asset('storage/app/public/'.$profile->photo) }}"
                             alt="Profile Photo"
                             class="w-full h-full object-cover">

                    @else

                        <span class="text-2xl font-bold text-gray-400">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>

                    @endif

                </div>


                <div class="flex-1 min-w-0">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Profile Photo
                    </label>

                    <input type="file"
                           name="photo"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-gray-600
                                  border-2 border-gray-300 rounded-xl
                                  bg-white p-2
                                  file:mr-3 file:rounded-lg file:border-0
                                  file:bg-emerald-50 file:px-3 file:py-2
                                  file:text-sm file:font-semibold
                                  file:text-emerald-700
                                  hover:file:bg-emerald-100
                                  focus:border-emerald-500 focus:outline-none">

                    <p class="text-xs text-gray-400 mt-2">
                        JPG, PNG or WEBP. Maximum 2MB.
                    </p>

                </div>

            </div>


            {{-- Personal Fields --}}
            <div class="grid md:grid-cols-2 gap-5">


                {{-- Full Name --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name *
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="profile-input">

                </div>


                {{-- Email --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           class="profile-input">

                </div>


                {{-- Phone --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mobile Number
                    </label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="profile-input">

                </div>


                {{-- Date of Birth --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Date of Birth
                    </label>

                    <input type="date"
                           name="date_of_birth"
                           value="{{ old('date_of_birth', optional($profile?->date_of_birth)->format('Y-m-d')) }}"
                           class="profile-input">

                </div>


                {{-- Gender --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Gender
                    </label>

                    <select name="gender"
                            class="profile-input">

                        <option value="">Select Gender</option>

                        @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $key => $value)

                            <option value="{{ $key }}"
                                @selected(old('gender', $profile?->gender) == $key)>
                                {{ $value }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Location --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Location
                    </label>

                    <select name="location_id"
                            class="profile-input">

                        <option value="">Select Location</option>

                        @foreach($locations as $location)

                            <option value="{{ $location->id }}"
                                @selected(old('location_id', $profile?->location_id) == $location->id)>

                                {{ $location->name }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Address --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Full Address
                    </label>

                    <textarea name="address"
                              rows="3"
                              class="profile-input resize-y">{{ old('address', $profile?->address) }}</textarea>

                </div>

            </div>

        </div>


        {{-- Professional Information --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7">

            <h2 class="text-lg font-bold text-gray-800 mb-6">
                Professional Information
            </h2>

            <div class="space-y-5">


                {{-- Headline --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Professional Headline
                    </label>

                    <input type="text"
                           name="headline"
                           value="{{ old('headline', $profile?->headline) }}"
                           placeholder="e.g. Web Developer | Digital Marketer"
                           class="profile-input">

                </div>


                {{-- About Me --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        About Me
                    </label>

                    <textarea name="bio"
                              rows="5"
                              placeholder="Write something about yourself..."
                              class="profile-input resize-y">{{ old('bio', $profile?->bio) }}</textarea>

                </div>


                {{-- Education --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Education
                    </label>

                    <input type="text"
                           name="education"
                           value="{{ old('education', $profile?->education) }}"
                           placeholder="e.g. BSc in Computer Science"
                           class="profile-input">

                </div>


                {{-- Experience Level --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Experience Level
                    </label>

                    <select name="experience_level"
                            class="profile-input">

                        <option value="">Select Experience</option>

                        @foreach([
                            'fresher' => 'Fresher',
                            'less_than_1_year' => 'Less than 1 Year',
                            '1_3_years' => '1-3 Years',
                            '3_5_years' => '3-5 Years',
                            '5_plus_years' => '5+ Years'
                        ] as $key => $value)

                            <option value="{{ $key }}"
                                @selected(old('experience_level', $profile?->experience_level) == $key)>

                                {{ $value }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Skills --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Skills
                    </label>

                    <p class="text-xs text-gray-500 mb-3">
                        Add up to 30 skills.
                    </p>

                    @php
                        $skills = old('skills', $profile?->skills ?? []);
                        $skills = array_pad($skills, 5, '');
                    @endphp

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($skills as $skill)

                            <input type="text"
                                   name="skills[]"
                                   value="{{ $skill }}"
                                   placeholder="e.g. Laravel"
                                   class="profile-input">

                        @endforeach

                    </div>

                </div>


                {{-- Website --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Website / Portfolio
                    </label>

                    <input type="url"
                           name="website"
                           value="{{ old('website', $profile?->website) }}"
                           placeholder="https://example.com"
                           class="profile-input">

                </div>

            </div>

        </div>


        {{-- Submit Button --}}
        <div class="flex justify-end">

            <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2
                           border border-emerald-700
                           px-8 py-3 bg-emerald-600
                           hover:bg-emerald-700
                           text-white font-semibold rounded-xl
                           transition">

                <i data-lucide="save" class="w-4 h-4"></i>

                Save Profile

            </button>

        </div>

    </form>

</div>

@endsection


{{-- Input Styles --}}
@push('styles')
<style>
    .profile-input {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;

        border: 2px solid #d1d5db;
        border-radius: 12px;

        background-color: #ffffff;
        color: #1f2937;

        font-size: 14px;
        line-height: 1.5;

        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .profile-input:hover {
        border-color: #9ca3af;
    }

    .profile-input:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }

    .profile-input::placeholder {
        color: #9ca3af;
    }

    .profile-input:disabled {
        background-color: #f3f4f6;
        cursor: not-allowed;
    }
</style>
@endpush


@push('scripts')
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endpush
