<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Platform administrator',
            ],
            [
                'name' => 'Job Seeker',
                'slug' => 'job-seeker',
                'description' => 'Person looking for employment',
            ],
            [
                'name' => 'Worker',
                'slug' => 'worker',
                'description' => 'Person looking for local work',
            ],
            [
                'name' => 'Employer',
                'slug' => 'employer',
                'description' => 'Person or organization hiring people',
            ],
            [
                'name' => 'Entrepreneur',
                'slug' => 'entrepreneur',
                'description' => 'Business owner or entrepreneur',
            ],
            [
                'name' => 'Investor',
                'slug' => 'investor',
                'description' => 'Person interested in investing',
            ],
            [
                'name' => 'Seeking Investment',
                'slug' => 'seeking-investment',
                'description' => 'Person seeking investment for starting or expanding a business',
            ],
            [
                'name' => 'Learner',
                'slug' => 'learner',
                'description' => 'Person looking for training',
            ],
            [
                'name' => 'Trainer',
                'slug' => 'trainer',
                'description' => 'Individual trainer or training provider',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
