
@extends('layouts.dashboard')

@section('title', 'কর্তৃপক্ষের যোগাযোগের তথ্য')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            কর্তৃপক্ষের যোগাযোগের তথ্য
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            আপনার আবেদন গৃহীত হয়েছে। নিচে পোস্টদাতার যোগাযোগের তথ্য দেওয়া হলো।
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-7 space-y-5">

        <div>
            <p class="text-sm text-gray-500">পোস্টের শিরোনাম</p>
            <h2 class="font-semibold text-gray-800 mt-1">
                {{ $businessPost->title }}
            </h2>
        </div>

        <div class="border-t border-gray-100 pt-5 space-y-4">

            <div>
                <p class="text-sm text-gray-500">যোগাযোগকারীর নাম</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $businessPost->contact_name ?: 'তথ্য দেওয়া হয়নি' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">মোবাইল নম্বর</p>

                @if($businessPost->contact_phone)
                    <a href="tel:{{ $businessPost->contact_phone }}"
                       class="text-emerald-700 font-semibold mt-1 inline-block">
                        {{ $businessPost->contact_phone }}
                    </a>
                @else
                    <p class="text-gray-500 mt-1">তথ্য দেওয়া হয়নি</p>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">WhatsApp</p>

                @if($businessPost->contact_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $businessPost->contact_whatsapp) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-emerald-700 font-semibold mt-1 inline-block">
                        {{ $businessPost->contact_whatsapp }}
                    </a>
                @else
                    <p class="text-gray-500 mt-1">তথ্য দেওয়া হয়নি</p>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">ইমেইল</p>

                @if($businessPost->contact_email)
                    <a href="mailto:{{ $businessPost->contact_email }}"
                       class="text-emerald-700 font-semibold mt-1 inline-block">
                        {{ $businessPost->contact_email }}
                    </a>
                @else
                    <p class="text-gray-500 mt-1">তথ্য দেওয়া হয়নি</p>
                @endif
            </div>

        </div>
    </div>

    <a href="{{ url()->previous() }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
        ← আগের পৃষ্ঠায় ফিরে যান
    </a>

</div>
@endsection
