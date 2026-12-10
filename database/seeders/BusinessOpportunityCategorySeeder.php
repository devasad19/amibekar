<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class BusinessOpportunityCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'ডিলারশিপ',
                'slug' => 'opportunity-dealership',
            ],
            [
                'name' => 'ডিস্ট্রিবিউটরশিপ',
                'slug' => 'opportunity-distributorship',
            ],
            [
                'name' => 'রিসেলার',
                'slug' => 'opportunity-reseller',
            ],
            [
                'name' => 'ফ্র্যাঞ্চাইজি',
                'slug' => 'opportunity-franchise',
            ],
            [
                'name' => 'পণ্য বিক্রির পার্টনার',
                'slug' => 'opportunity-product-selling-partner',
            ],
            [
                'name' => 'নতুন শাখা খোলার সুযোগ',
                'slug' => 'opportunity-new-branch',
            ],
            [
                'name' => 'ব্যবসা সম্প্রসারণের সুযোগ',
                'slug' => 'opportunity-business-expansion',
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'parent_id' => null,
                    'name' => $item['name'],
                    'description' => $item['name'] . ' সংক্রান্ত ব্যবসার সুযোগ',
                    'type' => 'business_opportunity',
                    'is_active' => true,
                ]
            );
        }
    }
}
