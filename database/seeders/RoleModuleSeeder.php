<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleModuleSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [

            'job-seeker' => [
                'title' => 'চাকরি ব্যবস্থাপনা',
                'icon' => '💼',
                'menus' => [
                    ['profile', 'আমার প্রোফাইল', '👤'],
                    ['cv-builder', 'CV তৈরি ও পরিচালনা', '📄'],
                    ['find-jobs', 'চাকরি খুঁজুন', '🔎'],
                    ['applications', 'আমার আবেদনসমূহ', '📨'],
                ],
            ],

            'worker' => [
                'title' => 'কাজ ব্যবস্থাপনা',
                'icon' => '🛠️',
                'menus' => [
                    ['worker-profile', 'আমার প্রোফাইল', '👤'],
                    ['find-work', 'কাজ খুঁজুন', '🔎'],
                    ['my-work', 'আমার কাজসমূহ', '🧰'],
                    ['work-applications', 'কাজের আবেদন', '📨'],
                ],
            ],


            'employer' => [
                'title' => 'নিয়োগ ব্যবস্থাপনা',
                'icon' => '🏢',
                'menus' => [
                    ['employer-profile', 'প্রতিষ্ঠানের প্রোফাইল', '🏢'],
                    ['post-job', 'নতুন চাকরি প্রকাশ', '➕'],
                    ['manage-jobs', 'চাকরি পরিচালনা', '💼'],
                    ['applicants', 'আবেদনকারী', '👥'],
                    ['find-candidates', 'প্রার্থী খুঁজুন', '🔎'],
                ],
            ],


            'entrepreneur' => [
                'title' => 'ব্যবসা ব্যবস্থাপনা',
                'icon' => '🏪',
                'menus' => [
                    ['entrepreneur-profile', 'ব্যবসার প্রোফাইল', '🏪'],
                    ['my-products', 'আমার পণ্য ও সেবা', '📦'],
                    ['business-opportunities', 'ব্যবসার সুযোগ', '💡'],
                    ['business-partnerships', 'ব্যবসায়িক সহযোগিতা', '🤝'],
                ],
            ],

            'investor' => [
                'title' => 'বিনিয়োগ ব্যবস্থাপনা',
                'icon' => '📈',
                'menus' => [
                    ['investor-profile', 'বিনিয়োগকারীর প্রোফাইল', '👤'],
                    ['investment-opportunities', 'বিনিয়োগের সুযোগ', '📈'],
                    ['investment-proposals', 'প্রস্তাবসমূহ', '📑'],
                    ['investment-partnerships', 'পার্টনারশিপ', '🤝'],
                ],
            ],

            'learner' => [
                'title' => 'শিক্ষা ব্যবস্থাপনা',
                'icon' => '🎓',
                'menus' => [
                    ['learner-profile', 'শিক্ষার্থীর প্রোফাইল', '👤'],
                    ['available-courses', 'কোর্স খুঁজুন', '📚'],
                    ['my-learning', 'আমার শেখা', '🎓'],
                    ['certificates', 'সার্টিফিকেট', '📜'],
                ],
            ],

            'trainer' => [
                'title' => 'প্রশিক্ষণ ব্যবস্থাপনা',
                'icon' => '👨‍🏫',
                'menus' => [
                    ['trainer-profile', 'প্রশিক্ষকের প্রোফাইল', '👤'],
                    ['my-courses', 'আমার কোর্স', '📚'],
                    ['create-course', 'নতুন কোর্স তৈরি', '➕'],
                    ['my-students', 'আমার শিক্ষার্থীরা', '👥'],
                ],
            ],

        ];

        foreach ($definitions as $roleSlug => $definition) {

            $role = Role::where('slug', $roleSlug)->first();

            if (!$role) {
                continue;
            }

            // Parent Menu Group
            $group = Module::updateOrCreate(
                ['slug' => $roleSlug . '-menu'],
                [
                    'parent_id' => null,
                    'name' => $definition['title'],
                    'description' => null,
                    'icon' => $definition['icon'],
                    'route_key' => null,
                    'page_content' => null,
                    'design_settings' => null,
                    'sort_order' => 1,
                    'is_active' => true,
                ]
            );

            $role->modules()->syncWithoutDetaching([
                $group->id => [
                    'can_view' => true,
                    'sort_order' => 1,
                ],
            ]);

            foreach ($definition['menus'] as $index => $menu) {

                [$slug, $name, $icon] = $menu;

                $module = Module::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'parent_id' => $group->id,
                        'name' => $name,
                        'description' => $name . ' পরিচালনা করুন।',
                        'icon' => $icon,
                        'route_key' => $slug,
                        'page_content' => [
                            'intro' => $name . ' সংক্রান্ত প্রয়োজনীয় তথ্য ও কার্যক্রম এখানে পাওয়া যাবে।',
                            'cards' => [],
                        ],
                        'design_settings' => [
                            'variant' => 'default',
                            'accent' => 'emerald',
                        ],
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );

                $role->modules()->syncWithoutDetaching([
                    $module->id => [
                        'can_view' => true,
                        'sort_order' => $index + 1,
                    ],
                ]);
            }

            // Dashboard Settings
            $dashboardTitles = [
                'job-seeker' => 'চাকরিপ্রার্থীর ড্যাশবোর্ড',
                'worker' => 'কর্মীর ড্যাশবোর্ড',
                'employer' => 'নিয়োগদাতার ড্যাশবোর্ড',
                'entrepreneur' => 'উদ্যোক্তার ড্যাশবোর্ড',
                'investor' => 'বিনিয়োগকারীর ড্যাশবোর্ড',
                'learner' => 'শিক্ষার্থীর ড্যাশবোর্ড',
                'trainer' => 'প্রশিক্ষকের ড্যাশবোর্ড',
            ];

            $role->dashboardSetting()->updateOrCreate(
                ['role_id' => $role->id],
                [
                    'title' => $dashboardTitles[$roleSlug],
                    'subtitle' => 'আপনার কার্যক্রম পরিচালনা করুন।',
                    'welcome_text' => 'Amibekar-এ আপনাকে স্বাগতম।',
                    'widgets' => [],
                    'design_settings' => [
                        'variant' => 'default',
                        'columns' => 3,
                    ],
                ]
            );
        }
    }
}
