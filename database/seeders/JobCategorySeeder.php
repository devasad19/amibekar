<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'তথ্যপ্রযুক্তি' => [
                'software-development' => 'সফটওয়্যার ডেভেলপমেন্ট',
                'web-development' => 'ওয়েব ডেভেলপমেন্ট',
                'networking' => 'নেটওয়ার্কিং',
                'it-support' => 'আইটি সাপোর্ট',
            ],

            'শিক্ষা' => [
                'teacher' => 'শিক্ষকতা',
                'lecturer' => 'প্রভাষক',
                'trainer' => 'প্রশিক্ষক',
            ],

            'চিকিৎসা ও স্বাস্থ্য' => [
                'doctor' => 'ডাক্তার',
                'nurse' => 'নার্স',
                'medical-assistant' => 'মেডিকেল অ্যাসিস্ট্যান্ট',
            ],

            'বিক্রয় ও বিপণন' => [
                'sales' => 'বিক্রয়',
                'marketing' => 'মার্কেটিং',
                'digital-marketing' => 'ডিজিটাল মার্কেটিং',
            ],

            'হিসাব ও অর্থ' => [
                'accountant' => 'হিসাবরক্ষক',
                'finance' => 'ফাইন্যান্স',
                'audit' => 'অডিট',
            ],

            'অফিস ও প্রশাসন' => [
                'office-assistant' => 'অফিস সহকারী',
                'receptionist' => 'রিসেপশনিস্ট',
                'hr' => 'মানবসম্পদ ব্যবস্থাপনা',
            ],

            'ইঞ্জিনিয়ারিং' => [
                'civil-engineer' => 'সিভিল ইঞ্জিনিয়ার',
                'electrical-engineer' => 'ইলেকট্রিক্যাল ইঞ্জিনিয়ার',
                'mechanical-engineer' => 'মেকানিক্যাল ইঞ্জিনিয়ার',
            ],

            'উৎপাদন ও কারখানা' => [
                'factory-worker' => 'কারখানা কর্মী',
                'machine-operator' => 'মেশিন অপারেটর',
                'supervisor' => 'সুপারভাইজার',
            ],

            'পরিবহন ও ডেলিভারি' => [
                'driver' => 'ড্রাইভার',
                'delivery-man' => 'ডেলিভারি কর্মী',
            ],

            'হোটেল ও রেস্টুরেন্ট' => [
                'chef' => 'শেফ',
                'waiter' => 'ওয়েটার',
                'restaurant-manager' => 'রেস্টুরেন্ট ম্যানেজার',
            ],

            'কৃষি ও মৎস্য' => [
                'agriculture' => 'কৃষিকাজ',
                'fisheries' => 'মৎস্যকাজ',
            ],

            'নির্মাণ ও কারিগরি' => [
                'electrician' => 'ইলেকট্রিশিয়ান',
                'plumber' => 'প্লাম্বার',
                'mason' => 'রাজমিস্ত্রি',
            ],

            'নিরাপত্তা' => [
                'security-guard' => 'নিরাপত্তাকর্মী',
                'security-supervisor' => 'নিরাপত্তা সুপারভাইজার',
            ],
        ];

        foreach ($data as $parentName => $children) {
            $parent = Category::updateOrCreate(
                ['slug' => 'job-' . array_search($parentName, array_keys($data))],
                [
                    'name' => $parentName,
                    'description' => $parentName . ' বিভাগ',
                    'type' => 'job',
                    'is_active' => true,
                ]
            );

            foreach ($children as $slug => $name) {
                Category::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'parent_id' => $parent->id,
                        'name' => $name,
                        'description' => $name,
                        'type' => 'job',
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}