
@php
    $education = $data['education'] ?? [];

    if (empty($education) && !empty($data['education_level'])) {
        $education[] = [
            'degree' => $data['education_level'] ?? '',
            'subject' => $data['field_of_study'] ?? '',
            'institution' => $data['institution'] ?? '',
            'result' => '',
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
@endphp

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} - CV</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 25px;
            background: #e5e7eb;
            color: #1f2937;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .toolbar {
            max-width: 850px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .toolbar a,
        .toolbar button {
            padding: 10px 18px;
            border: 0;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        .toolbar a { background: white; color: #374151; }
        .toolbar button { background: #2563eb; color: white; }

        .cv-page {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            padding: 20mm;
            background: white;
            box-shadow: 0 4px 25px rgba(0,0,0,.12);
        }

        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
            color: #1e40af;
        }

        .header h2 {
            margin: 5px 0 10px;
            font-size: 17px;
            font-weight: normal;
            color: #4b5563;
        }

        .contact {
            font-size: 12px;
            color: #4b5563;
            overflow-wrap: anywhere;
        }

        .section {
            margin-bottom: 23px;
            page-break-inside: avoid;
        }

        .section h3 {
            margin: 0 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #cbd5e1;
            color: #1e40af;
            font-size: 15px;
        }

        .entry {
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .entry h4 {
            margin: 0;
            font-size: 14px;
            color: #1f2937;
        }

        .entry .sub {
            color: #4b5563;
            font-size: 12px;
            margin: 2px 0;
        }

        .entry p,
        .section p {
            margin: 5px 0;
            font-size: 13px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .skill {
            padding: 4px 9px;
            border-radius: 5px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            body { padding: 0; background: white; }
            .toolbar { display: none; }
            .cv-page {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 20mm;
                box-shadow: none;
            }
        }

        @media screen and (max-width: 700px) {
            body { padding: 8px; }
            .cv-page {
                width: 100%;
                min-height: auto;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <a href="{{ route('dashboard.job-seeker.cv-builder.index') }}">
        সম্পাদনা করুন
    </a>

    <button onclick="window.print()">
        PDF সংরক্ষণ করুন
    </button>
</div>

<main class="cv-page">

    {{-- Personal Header --}}
    <header class="header">

        <h1>{{ $user->name }}</h1>

        <h2>
            {{ $data['professional_title'] ?? '' }}
        </h2>

        <div class="contact">

            @if(!empty($data['cv_phone']))
                {{ $data['cv_phone'] }} |
            @endif

            {{ $user->email }}

            @if(!empty($data['date_of_birth']))
                <br>জন্মতারিখ: {{ $data['date_of_birth'] }}
            @endif

            @if(!empty($data['nationality']))
                <br>জাতীয়তা: {{ $data['nationality'] }}
            @endif

            @if(!empty($data['cv_address']))
                <br>ঠিকানা: {{ $data['cv_address'] }}
            @endif

            @if(!empty($data['portfolio_url']))
                <br>Portfolio: {{ $data['portfolio_url'] }}
            @endif

            @if(!empty($data['linkedin_url']))
                <br>LinkedIn: {{ $data['linkedin_url'] }}
            @endif

        </div>

    </header>


    {{-- Career Summary --}}
    @if(!empty($data['career_summary']))
        <section class="section">
            <h3>Career Summary</h3>
            <p>{{ $data['career_summary'] }}</p>
        </section>
    @endif


    {{-- Personal Statement --}}
    @if(!empty($data['personal_statement']))
        <section class="section">
            <h3>Personal Statement</h3>
            <p>{{ $data['personal_statement'] }}</p>
        </section>
    @endif


    {{-- Career Objective --}}
    @if(!empty($data['career_objective']))
        <section class="section">
            <h3>Career Objective</h3>
            <p>{{ $data['career_objective'] }}</p>
        </section>
    @endif


    {{-- Academic Education --}}
    @if(collect($education)->contains(fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()))
        <section class="section">

            <h3>Academic Education</h3>

            @foreach($education as $item)
                @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())
                    <div class="entry">

                        <h4>{{ $item['degree'] ?? '' }}</h4>

                        <p class="sub">
                            {{ $item['institution'] ?? '' }}
                            @if(!empty($item['subject']))
                                | {{ $item['subject'] }}
                            @endif
                        </p>

                        <p>
                            @if(!empty($item['result']))
                                ফলাফল: {{ $item['result'] }}
                            @endif

                            @if(!empty($item['passing_year']))
                                | পাসের বছর: {{ $item['passing_year'] }}
                            @endif
                        </p>

                    </div>
                @endif
            @endforeach

        </section>
    @endif


    {{-- Job Experience --}}
    @if(collect($experiences)->contains(fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()))
        <section class="section">

            <h3>Job Experience</h3>

            @foreach($experiences as $item)
                @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())
                    <div class="entry">

                        <h4>{{ $item['designation'] ?? '' }}</h4>

                        <p class="sub">
                            {{ $item['company'] ?? '' }}

                            @if(!empty($item['employment_type']))
                                | {{ $item['employment_type'] }}
                            @endif
                        </p>

                        <p class="sub">
                            {{ $item['start_date'] ?? '' }}

                            @if(!empty($item['currently_working']))
                                — বর্তমানে কর্মরত
                            @elseif(!empty($item['end_date']))
                                — {{ $item['end_date'] }}
                            @endif
                        </p>

                        @if(!empty($item['description']))
                            <p>{{ $item['description'] }}</p>
                        @endif

                    </div>
                @endif
            @endforeach

        </section>
    @endif


    {{-- Skills --}}
    @if(!empty($data['skills']))
        <section class="section">

            <h3>Skills</h3>

            <div class="skills">
                @foreach(explode(',', $data['skills']) as $skill)
                    @if(trim($skill) !== '')
                        <span class="skill">{{ trim($skill) }}</span>
                    @endif
                @endforeach
            </div>

        </section>
    @endif


    {{-- Certifications --}}
    @if(collect($certifications)->contains(fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()))
        <section class="section">

            <h3>Professional Certification</h3>

            @foreach($certifications as $item)
                @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())
                    <div class="entry">

                        <h4>{{ $item['name'] ?? '' }}</h4>

                        <p class="sub">
                            {{ $item['organization'] ?? '' }}

                            @if(!empty($item['issue_date']))
                                | {{ $item['issue_date'] }}
                            @endif
                        </p>

                        @if(!empty($item['credential_id']))
                            <p>Credential ID: {{ $item['credential_id'] }}</p>
                        @endif

                    </div>
                @endif
            @endforeach

        </section>
    @endif


    {{-- Special Qualifications --}}
    @if(collect($qualifications)->contains(fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()))
        <section class="section">

            <h3>Special Qualification</h3>

            @foreach($qualifications as $item)
                @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())
                    <div class="entry">

                        <h4>{{ $item['title'] ?? '' }}</h4>

                        @if(!empty($item['description']))
                            <p>{{ $item['description'] }}</p>
                        @endif

                    </div>
                @endif
            @endforeach

        </section>
    @endif


    {{-- Training --}}
    @if(collect($trainings)->contains(fn($item) => collect($item)->filter(fn($v) => filled($v))->isNotEmpty()))
        <section class="section">

            <h3>Training</h3>

            @foreach($trainings as $item)
                @if(collect($item)->filter(fn($v) => filled($v))->isNotEmpty())
                    <div class="entry">

                        <h4>{{ $item['name'] ?? '' }}</h4>

                        <p class="sub">
                            {{ $item['organization'] ?? '' }}

                            @if(!empty($item['duration']))
                                | {{ $item['duration'] }}
                            @endif

                            @if(!empty($item['year']))
                                | {{ $item['year'] }}
                            @endif
                        </p>

                    </div>
                @endif
            @endforeach

        </section>
    @endif

</main>

</body>
</html>
