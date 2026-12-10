<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class BusinessCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'business_product' => [
                'পোশাক ও ফ্যাশন',
                'খাদ্য ও পানীয়',
                'কৃষি ও কৃষিপণ্য',
                'ইলেকট্রনিক্স',
                'মোবাইল ও কম্পিউটার',
                'গৃহস্থালি পণ্য',
                'স্বাস্থ্য ও সৌন্দর্য',
                'শিক্ষা ও বই',
                'নির্মাণ সামগ্রী',
                'অন্যান্য পণ্য',
            ],

            'business_service' => [
                'আইটি ও সফটওয়্যার',
                'ডিজিটাল মার্কেটিং',
                'গ্রাফিক্স ও ডিজাইন',
                'ওয়েবসাইট ও অ্যাপ ডেভেলপমেন্ট',
                'শিক্ষা ও প্রশিক্ষণ',
                'পরামর্শ ও কনসালটেন্সি',
                'মেরামত ও রক্ষণাবেক্ষণ',
                'পরিবহন ও ডেলিভারি',
                'স্বাস্থ্য ও ব্যক্তিগত সেবা',
                'অন্যান্য সেবা',
            ],
        ];

        foreach ($categories as $type => $names) {
            foreach ($names as $index => $name) {
                $slug = $type . '-' . ($index + 1);

                Category::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'parent_id' => null,
                        'name' => $name,
                        'description' => $name . ' সম্পর্কিত ক্যাটাগরি',
                        'type' => $type,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
