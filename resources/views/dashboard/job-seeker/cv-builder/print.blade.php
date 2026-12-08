
@php
    $education = $data['education'] ?? [];

    if (empty($education) && !empty($data['education_level'])) {
        $education[] = [
            'degree' => $data['education_level'] ?? '',
            'subject' => $data['field_of_study'] ?? '',
            'institution' => $data['institution'] ?? '',
            'result' => '',
            'start_year' => '',
            'passing_year' => $data['passing_year'] ?? '',
        ];
    }

    $experiences = $data['experiences'] ?? [];

    if (empty($experiences) && !empty($data['experience_details'])) {
        $experiences[] = [
            'company' => '',
            'designation' => '',
            'description' => $data['experience_details'],
        ];
    }

    $certifications = $data['certifications'] ?? [];
    $qualifications = $data['special_qualifications'] ?? [];
    $trainings = $data['trainings'] ?? [];

    $hasEducation = collect($education)->contains(
        fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()
    );

    $hasExperience = collect($experiences)->contains(
        fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()
    );

    $hasCertifications = collect($certifications)->contains(
        fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()
    );

    $hasQualifications = collect($qualifications)->contains(
        fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()
    );

    $hasTrainings = collect($trainings)->contains(
        fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()
    );

    $skills = array_filter(
        array_map('trim', explode(',', $data['skills'] ?? ''))
    );

    $hasContact =
        !empty($data['cv_phone']) ||
        !empty($user->email) ||
        !empty($data['cv_address']) ||
        !empty($data['portfolio_url']) ||
        !empty($data['linkedin_url']);

    $formatDate = function ($date) {
        if (!$date) return '';

        try {
            return \Carbon\Carbon::parse($date)->format('M Y');
        } catch (\Throwable $e) {
            return $date;
        }
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $user->name }} - Professional CV</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #e9edf3;
            color: #263445;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.55;
        }

        .toolbar {
            max-width: 210mm;
            margin: 0 auto 18px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .toolbar a,
        .toolbar button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar a {
            background: #fff;
            color: #263445;
            border: 1px solid #dce3ec;
        }

        .toolbar button {
            background: #17365d;
            color: #fff;
        }

        .cv-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 8px 35px rgba(20, 35, 55, .13);
        }

        /* Header */

        .cv-header {
            background: #17365d;
            color: #fff;
            padding: 35px 42px 30px;
            position: relative;
        }

        .cv-header::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 42px;
            width: 65px;
            height: 4px;
            background: #56b4a9;
        }

        .cv-name {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: .5px;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .cv-title {
            margin-top: 8px;
            color: #c8d9eb;
            font-size: 15px;
            font-weight: 500;
        }

        .cv-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            margin-top: 22px;
            color: #e1eaf4;
            font-size: 11px;
        }

        .contact-item {
            overflow-wrap: anywhere;
        }

        .contact-label {
            color: #8fd2c7;
            font-weight: 700;
            margin-right: 4px;
        }

        .cv-contact a {
            color: #e1eaf4;
            text-decoration: none;
        }

        /* Main Layout */

        .cv-content {
            display: grid;
            grid-template-columns: 1fr 245px;
            min-height: 220mm;
        }

        .main-column {
            padding: 34px 35px 38px 42px;
        }

        .side-column {
            padding: 34px 27px;
            background: #f4f7fa;
            border-left: 1px solid #e6ebf1;
        }

        /* Sections */

        .section {
            margin-bottom: 29px;
            page-break-inside: auto;
        }

        .section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 17px;
            color: #17365d;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-title::before {
            content: "";
            display: inline-block;
            width: 4px;
            height: 19px;
            flex-shrink: 0;
            border-radius: 3px;
            background: #259b8b;
        }

        .section p {
            margin: 0;
            color: #48576a;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Timeline Entries */

        .timeline {
            position: relative;
            padding-left: 19px;
            border-left: 1px solid #d5dee8;
            margin-left: 5px;
        }

        .entry {
            position: relative;
            margin-bottom: 21px;
            page-break-inside: avoid;
        }

        .entry:last-child {
            margin-bottom: 0;
        }

        .entry::before {
            content: "";
            position: absolute;
            left: -24px;
            top: 5px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #259b8b;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px #259b8b;
        }

        .entry-title {
            margin: 0;
            color: #263b55;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .entry-subtitle {
            margin-top: 3px;
            color: #52677f;
            font-size: 11px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .entry-date {
            display: inline-block;
            margin-top: 6px;
            color: #218578;
            font-size: 10px;
            font-weight: 700;
        }

        .entry-description {
            margin-top: 8px !important;
            color: #596779 !important;
            font-size: 11px !important;
        }

        .entry-meta {
            margin-top: 6px;
            color: #64748b;
            font-size: 10px;
        }

        /* Skills */

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .skill {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            background: #e5f2f0;
            color: #17685f;
            font-size: 10px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* Sidebar */

        .side-section {
            margin-bottom: 27px;
            page-break-inside: avoid;
        }

        .side-title {
            margin: 0 0 13px;
            padding-bottom: 8px;
            border-bottom: 2px solid #d9e4ec;
            color: #17365d;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .side-text {
            color: #526174;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .side-item {
            margin-bottom: 13px;
        }

        .side-item:last-child {
            margin-bottom: 0;
        }

        .side-item strong {
            display: block;
            color: #34465b;
            font-size: 11px;
            margin-bottom: 3px;
        }

        .side-item span {
            display: block;
            color: #718096;
            font-size: 10px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .side-item p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 10px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .profile-detail {
            margin-bottom: 13px;
        }

        .profile-detail small {
            display: block;
            margin-bottom: 3px;
            color: #8795a5;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .profile-detail span {
            color: #405168;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        /* Footer */

        .cv-footer {
            padding: 12px 42px;
            border-top: 1px solid #e7edf2;
            color: #9aa5b1;
            font-size: 9px;
            text-align: center;
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            html, body {
                width: 210mm;
                margin: 0;
                padding: 0;
                background: #fff;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .toolbar {
                display: none !important;
            }

            .cv-page {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                box-shadow: none;
            }

            .section,
            .side-section {
                page-break-inside: auto;
            }

            .entry {
                page-break-inside: avoid;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }

        @media screen and (max-width: 760px) {
            body {
                padding: 8px;
            }

            .cv-page {
                width: 100%;
                min-height: auto;
            }

            .cv-header {
                padding: 27px 23px;
            }

            .cv-header::after {
                left: 23px;
            }

            .cv-name {
                font-size: 25px;
            }

            .cv-content {
                grid-template-columns: 1fr;
            }

            .main-column {
                padding: 27px 23px;
            }

            .side-column {
                padding: 25px 23px;
                border-left: 0;
                border-top: 1px solid #e6ebf1;
            }

            .cv-footer {
                padding: 12px 20px;
            }

            .toolbar {
                justify-content: stretch;
            }

            .toolbar a,
            .toolbar button {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <a href="{{ route('dashboard.job-seeker.cv-builder.index') }}">
        ← সম্পাদনা করুন
    </a>

    <button onclick="window.print()">
        PDF সংরক্ষণ করুন
    </button>
</div>

<main class="cv-page">

    {{-- Header --}}
    <header class="cv-header">

        <h1 class="cv-name">
            {{ $user->name }}
        </h1>

        @if(!empty($data['professional_title']))
            <div class="cv-title">
                {{ $data['professional_title'] }}
            </div>
        @endif

        @if($hasContact)
            <div class="cv-contact">

                @if(!empty($data['cv_phone']))
                    <div class="contact-item">
                        <span class="contact-label">PHONE</span>
                        {{ $data['cv_phone'] }}
                    </div>
                @endif

                @if(!empty($user->email))
                    <div class="contact-item">
                        <span class="contact-label">EMAIL</span>
                        {{ $user->email }}
                    </div>
                @endif

                @if(!empty($data['cv_address']))
                    <div class="contact-item">
                        <span class="contact-label">ADDRESS</span>
                        {{ $data['cv_address'] }}
                    </div>
                @endif

                @if(!empty($data['portfolio_url']))
                    <div class="contact-item">
                        <span class="contact-label">PORTFOLIO</span>
                        {{ $data['portfolio_url'] }}
                    </div>
                @endif

                @if(!empty($data['linkedin_url']))
                    <div class="contact-item">
                        <span class="contact-label">LINKEDIN</span>
                        {{ $data['linkedin_url'] }}
                    </div>
                @endif

            </div>
        @endif

    </header>


    <div class="cv-content">

        {{-- Main Column --}}
        <div class="main-column">

            {{-- Career Summary --}}
            @if(!empty($data['career_summary']))
                <section class="section">
                    <h2 class="section-title">Professional Summary</h2>
                    <p>{{ $data['career_summary'] }}</p>
                </section>
            @endif


            {{-- Career Objective --}}
            @if(!empty($data['career_objective']))
                <section class="section">
                    <h2 class="section-title">Career Objective</h2>
                    <p>{{ $data['career_objective'] }}</p>
                </section>
            @endif


            {{-- Experience --}}
            @if($hasExperience)
                <section class="section">

                    <h2 class="section-title">Work Experience</h2>

                    <div class="timeline">

                        @foreach($experiences as $item)
                            @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())

                                <div class="entry">

                                    @if(!empty($item['designation']))
                                        <h3 class="entry-title">
                                            {{ $item['designation'] }}
                                        </h3>
                                    @endif

                                    @if(!empty($item['company']))
                                        <div class="entry-subtitle">
                                            {{ $item['company'] }}
                                        </div>
                                    @endif

                                    @if(!empty($item['employment_type']))
                                        <div class="entry-meta">
                                            {{ $item['employment_type'] }}
                                        </div>
                                    @endif

                                    @if(!empty($item['start_date']) || !empty($item['end_date']) || !empty($item['currently_working']))
                                        <div class="entry-date">

                                            {{ $formatDate($item['start_date'] ?? null) }}

                                            @if(!empty($item['currently_working']))
                                                — Present
                                            @elseif(!empty($item['end_date']))
                                                — {{ $formatDate($item['end_date']) }}
                                            @endif

                                        </div>
                                    @endif

                                    @if(!empty($item['description']))
                                        <p class="entry-description">
                                            {{ $item['description'] }}
                                        </p>
                                    @endif

                                </div>

                            @endif
                        @endforeach

                    </div>
                </section>
            @endif


            {{-- Education --}}
            @if($hasEducation)
                <section class="section">

                    <h2 class="section-title">Academic Qualification</h2>

                    <div class="timeline">

                        @foreach($education as $item)
                            @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())

                                <div class="entry">

                                    @if(!empty($item['degree']))
                                        <h3 class="entry-title">
                                            {{ $item['degree'] }}
                                        </h3>
                                    @endif

                                    @if(!empty($item['institution']))
                                        <div class="entry-subtitle">
                                            {{ $item['institution'] }}
                                        </div>
                                    @endif

                                    @if(!empty($item['subject']))
                                        <div class="entry-meta">
                                            Subject: {{ $item['subject'] }}
                                        </div>
                                    @endif

                                    @if(!empty($item['start_year']) || !empty($item['passing_year']))
                                        <div class="entry-date">

                                            @if(!empty($item['start_year']))
                                                {{ $item['start_year'] }}
                                            @endif

                                            @if(!empty($item['start_year']) && !empty($item['passing_year']))
                                                —
                                            @endif

                                            @if(!empty($item['passing_year']))
                                                {{ $item['passing_year'] }}
                                            @endif

                                        </div>
                                    @endif

                                    @if(!empty($item['result']))
                                        <div class="entry-meta">
                                            Result: {{ $item['result'] }}
                                        </div>
                                    @endif

                                </div>

                            @endif
                        @endforeach

                    </div>
                </section>
            @endif


            {{-- Personal Statement --}}
            @if(!empty($data['personal_statement']))
                <section class="section">
                    <h2 class="section-title">Personal Statement</h2>
                    <p>{{ $data['personal_statement'] }}</p>
                </section>
            @endif


            {{-- Certifications --}}
            @if($hasCertifications)
                <section class="section">

                    <h2 class="section-title">Professional Certifications</h2>

                    <div class="timeline">

                        @foreach($certifications as $item)
                            @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())

                                <div class="entry">

                                    @if(!empty($item['name']))
                                        <h3 class="entry-title">
                                            {{ $item['name'] }}
                                        </h3>
                                    @endif

                                    @if(!empty($item['organization']))
                                        <div class="entry-subtitle">
                                            {{ $item['organization'] }}
                                        </div>
                                    @endif

                                    @if(!empty($item['issue_date']))
                                        <div class="entry-date">
                                            {{ $formatDate($item['issue_date']) }}
                                        </div>
                                    @endif

                                    @if(!empty($item['credential_id']))
                                        <div class="entry-meta">
                                            Credential ID: {{ $item['credential_id'] }}
                                        </div>
                                    @endif

                                </div>

                            @endif
                        @endforeach

                    </div>
                </section>
            @endif

        </div>


        {{-- Sidebar --}}
        <aside class="side-column">

            {{-- Personal Details --}}
            @if(!empty($data['date_of_birth']) || !empty($data['nationality']))
                <section class="side-section">

                    <h2 class="side-title">Personal Details</h2>

                    @if(!empty($data['date_of_birth']))
                        <div class="profile-detail">
                            <small>Date of Birth</small>
                            <span>{{ $data['date_of_birth'] }}</span>
                        </div>
                    @endif

                    @if(!empty($data['nationality']))
                        <div class="profile-detail">
                            <small>Nationality</small>
                            <span>{{ $data['nationality'] }}</span>
                        </div>
                    @endif

                </section>
            @endif


            {{-- Skills --}}
            @if(count($skills))
                <section class="side-section">

                    <h2 class="side-title">Skills</h2>

                    <div class="skills">
                        @foreach($skills as $skill)
                            <span class="skill">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                </section>
            @endif


            {{-- Special Qualifications --}}
            @if($hasQualifications)
                <section class="side-section">

                    <h2 class="side-title">Special Qualifications</h2>

                    @foreach($qualifications as $item)
                        @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())

                            <div class="side-item">

                                @if(!empty($item['title']))
                                    <strong>{{ $item['title'] }}</strong>
                                @endif

                                @if(!empty($item['description']))
                                    <p>{{ $item['description'] }}</p>
                                @endif

                            </div>

                        @endif
                    @endforeach

                </section>
            @endif


            {{-- Training --}}
            @if($hasTrainings)
                <section class="side-section">

                    <h2 class="side-title">Training</h2>

                    @foreach($trainings as $item)
                        @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())

                            <div class="side-item">

                                @if(!empty($item['name']))
                                    <strong>{{ $item['name'] }}</strong>
                                @endif

                                @if(!empty($item['organization']))
                                    <span>{{ $item['organization'] }}</span>
                                @endif

                                @if(!empty($item['duration']))
                                    <span>{{ $item['duration'] }}</span>
                                @endif

                                @if(!empty($item['year']))
                                    <span>{{ $item['year'] }}</span>
                                @endif

                            </div>

                        @endif
                    @endforeach

                </section>
            @endif

        </aside>

    </div>


    <footer class="cv-footer">
        PROFESSIONAL CURRICULUM VITAE
    </footer>

</main>

</body>
</html>
