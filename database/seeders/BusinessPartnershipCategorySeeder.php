<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class BusinessPartnershipCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'বিনিয়োগকারী প্রয়োজন',
                'slug' => 'partnership-investor-needed',
            ],
            [
                'name' => 'ব্যবসা পরিচালনার পার্টনার প্রয়োজন',
                'slug' => 'partnership-business-operator',
            ],
            [
                'name' => 'পুঁজি ও দক্ষতার অংশীদার প্রয়োজন',
                'slug' => 'partnership-capital-and-skill',
            ],
            [
                'name' => 'উৎপাদক ও বিপণন পার্টনার',
                'slug' => 'partnership-producer-marketer',
            ],
            [
                'name' => 'যৌথ উদ্যোগ বা Joint Venture',
                'slug' => 'partnership-joint-venture',
            ],
            [
                'name' => 'ব্যবসায়িক অংশীদার খোঁজা',
                'slug' => 'partnership-business-partner',
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'parent_id' => null,
                    'name' => $item['name'],
                    'description' => $item['name'] . ' সংক্রান্ত ব্যবসায়িক সহযোগিতা',
                    'type' => 'business_partnership',
                    'is_active' => true,
                ]
            );
        }
    }
}
