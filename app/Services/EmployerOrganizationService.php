<?php

namespace App\Services;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployerOrganizationService
{
    public function sync(User $user, array $profileData): Organization
    {
        return DB::transaction(function () use ($user, $profileData) {

            // এই User-এর আগের মালিকানাধীন Organization খুঁজুন
            $organization = $user->organizations()
                ->wherePivot('role', 'owner')
                ->lockForUpdate()
                ->first();

            $companyName = trim(
                $profileData['company_name'] ?? ''
            );

            if ($companyName === '') {
                throw new \InvalidArgumentException(
                    'প্রতিষ্ঠানের নাম পাওয়া যায়নি।'
                );
            }

            if (!$organization) {
                $slugBase = Str::slug($companyName);

                if ($slugBase === '') {
                    $slugBase = 'organization';
                }

                // একই নাম হলেও slug আলাদা থাকবে
                $slug = $slugBase . '-' . $user->id;

                $organization = new Organization();
                $organization->slug = $slug;
            }

            $organization->name = $companyName;

            $organization->organization_type =
                $profileData['company_type'] ?? 'company';

            $organization->logo =
                $profileData['company_logo']
                ?? $organization->logo;

            $organization->description =
                $profileData['company_description'] ?? null;

            $organization->website =
                $profileData['website'] ?? null;

            $organization->email =
                $profileData['company_email'] ?? null;

            $organization->phone =
                $profileData['company_phone'] ?? null;

            $organization->address =
                $profileData['company_address'] ?? null;

            // District-এর সঙ্গে locations টেবিলের name মিলিয়ে ID নিন
            $district = $profileData['district'] ?? null;

            if ($district) {
                $location = \App\Models\Location::query()
                    ->where('name', $district)
                    ->where('is_active', true)
                    ->first();

                $organization->location_id =
                    $location?->id;
            }

            // Profile সম্পন্ন হলেও verification আলাদা থাকবে
            $organization->verification_status ??= 'pending';
            $organization->is_active = true;

            $organization->save();

            // Organization-এর মালিক হিসেবে User যুক্ত করুন
            $user->organizations()->syncWithoutDetaching([
                $organization->id => [],
            ]);

            $user->organizations()->updateExistingPivot(
                $organization->id,
                [
                    'role' => 'owner',
                    'status' => 'active',
                ]
            );

            return $organization;
        });
    }
}
