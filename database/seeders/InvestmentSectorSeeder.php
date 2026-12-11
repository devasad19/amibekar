<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvestmentSectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            [
                'name' => 'কৃষি',
                'slug' => 'agriculture',
                'description' => 'কৃষি উৎপাদন ও কৃষিভিত্তিক ব্যবসা।',
            ],
            [
                'name' => 'মৎস্য',
                'slug' => 'fisheries',
                'description' => 'মাছ চাষ, মৎস্য উৎপাদন ও বিপণন।',
            ],
            [
                'name' => 'পশুপালন',
                'slug' => 'livestock',
                'description' => 'গবাদিপশু, হাঁস-মুরগি ও পশুপালনভিত্তিক ব্যবসা।',
            ],
            [
                'name' => 'খাদ্য ও রেস্টুরেন্ট',
                'slug' => 'food-restaurant',
                'description' => 'খাদ্য উৎপাদন, প্রক্রিয়াজাতকরণ ও রেস্টুরেন্ট ব্যবসা।',
            ],
            [
                'name' => 'উৎপাদন ও কারখানা',
                'slug' => 'manufacturing',
                'description' => 'শিল্প, উৎপাদন ও কারখানাভিত্তিক উদ্যোগ।',
            ],
            [
                'name' => 'পাইকারি ও খুচরা ব্যবসা',
                'slug' => 'wholesale-retail',
                'description' => 'পাইকারি, খুচরা ও বাণিজ্যিক উদ্যোগ।',
            ],
            [
                'name' => 'প্রযুক্তি ও IT',
                'slug' => 'technology-it',
                'description' => 'সফটওয়্যার, প্রযুক্তি ও ডিজিটাল সেবা।',
            ],
            [
                'name' => 'পরিবহন ও লজিস্টিকস',
                'slug' => 'transport-logistics',
                'description' => 'পরিবহন, ডেলিভারি ও সরবরাহ ব্যবস্থা।',
            ],
            [
                'name' => 'শিক্ষা ও প্রশিক্ষণ',
                'slug' => 'education-training',
                'description' => 'শিক্ষা, প্রশিক্ষণ ও দক্ষতা উন্নয়ন।',
            ],
            [
                'name' => 'স্বাস্থ্যসেবা',
                'slug' => 'healthcare',
                'description' => 'স্বাস্থ্যসেবা ও স্বাস্থ্যসংশ্লিষ্ট উদ্যোগ।',
            ],
            [
                'name' => 'রিয়েল এস্টেট ও নির্মাণ',
                'slug' => 'real-estate-construction',
                'description' => 'জমি, আবাসন ও নির্মাণ খাত।',
            ],
            [
                'name' => 'অন্যান্য',
                'slug' => 'other-investment-sector',
                'description' => 'অন্যান্য বিনিয়োগ খাত।',
            ],
        ];

        foreach ($sectors as $sector) {
            DB::table('categories')->updateOrInsert(
                [
                    'slug' => $sector['slug'],
                ],
                [
                    'name' => $sector['name'],
                    'description' => $sector['description'],
                    'type' => 'investment_sector',
                    'parent_id' => null,
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
