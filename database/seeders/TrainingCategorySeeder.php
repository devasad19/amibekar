<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class TrainingCategorySeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Main Training Category
        |--------------------------------------------------------------------------
        */

        $parent = Category::updateOrCreate(
            [
                'slug' => 'training',
            ],
            [
                'parent_id' => null,
                'name' => 'প্রশিক্ষণ ও দক্ষতা উন্নয়ন',
                'description' => 'বিভিন্ন বিষয়ে প্রশিক্ষণ, কোর্স ও দক্ষতা উন্নয়নের বিভাগ।',
                'type' => 'training',
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Training Subcategories
        |--------------------------------------------------------------------------
        */

        $categories = [

            [
                'name' => 'আইটি ও ডিজিটাল দক্ষতা',
                'slug' => 'training-it-digital',
                'description' => 'কম্পিউটার, প্রোগ্রামিং, ওয়েব ডেভেলপমেন্ট ও ডিজিটাল প্রযুক্তি।',
            ],

            [
                'name' => 'ফ্রিল্যান্সিং ও অনলাইন আয়',
                'slug' => 'training-freelancing',
                'description' => 'ফ্রিল্যান্সিং, রিমোট কাজ ও অনলাইন আয়ের প্রশিক্ষণ।',
            ],

            [
                'name' => 'কারিগরি ও ভোকেশনাল',
                'slug' => 'training-technical',
                'description' => 'ইলেকট্রিক্যাল, প্লাম্বিং, মেকানিক্যাল ও অন্যান্য কারিগরি প্রশিক্ষণ।',
            ],

            [
                'name' => 'ভাষা শিক্ষা',
                'slug' => 'training-language',
                'description' => 'ইংরেজি, আরবি, জাপানি, কোরিয়ানসহ বিভিন্ন ভাষার কোর্স।',
            ],

            [
                'name' => 'ব্যবসা ও উদ্যোক্তা উন্নয়ন',
                'slug' => 'training-business',
                'description' => 'ব্যবসা পরিচালনা, উদ্যোক্তা তৈরি ও ব্যবস্থাপনা প্রশিক্ষণ।',
            ],

            [
                'name' => 'কৃষি ও প্রাণিসম্পদ',
                'slug' => 'training-agriculture',
                'description' => 'কৃষি, মৎস্য, পশুপালন ও আধুনিক কৃষি প্রযুক্তি।',
            ],

            [
                'name' => 'ডিজাইন ও সৃজনশীল কাজ',
                'slug' => 'training-design',
                'description' => 'গ্রাফিক ডিজাইন, UI/UX, ভিডিও এডিটিং ও সৃজনশীল দক্ষতা।',
            ],

            [
                'name' => 'স্বাস্থ্য ও সেবামূলক প্রশিক্ষণ',
                'slug' => 'training-health-service',
                'description' => 'প্রাথমিক স্বাস্থ্যসেবা, পরিচর্যা ও সেবামূলক দক্ষতা।',
            ],

            [
                'name' => 'যোগাযোগ ও ব্যক্তিগত দক্ষতা',
                'slug' => 'training-soft-skills',
                'description' => 'যোগাযোগ, নেতৃত্ব, সময় ব্যবস্থাপনা ও কর্মক্ষেত্রের দক্ষতা।',
            ],

            [
                'name' => 'অন্যান্য প্রশিক্ষণ',
                'slug' => 'training-others',
                'description' => 'অন্যান্য পেশাগত ও দক্ষতা উন্নয়নমূলক প্রশিক্ষণ।',
            ],

        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                [
                    'slug' => $item['slug'],
                ],
                [
                    'parent_id' => $parent->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'type' => 'training',
                    'is_active' => true,
                ]
            );
        }
    }
}
