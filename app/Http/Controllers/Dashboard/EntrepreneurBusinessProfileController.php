<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\RoleProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EntrepreneurBusinessProfileController extends Controller
{
    /**
     * Entrepreneur RoleProfile খুঁজে বের করা।
     */
    private function getRoleProfile(): RoleProfile
    {
        $role = Role::where('slug', 'entrepreneur')->firstOrFail();

        return RoleProfile::firstOrNew([
            'user_id' => auth()->id(),
            'role_id' => $role->id,
        ]);
    }


    /**
     * Business Profile Edit Page
     */
    public function edit()
    {
        $roleProfile = $this->getRoleProfile();

        $data = $roleProfile->data ?? [];

        $locations = DB::table('locations')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'parent_id']);

        return view(
            'dashboard.entrepreneur.business-profile.edit',
            compact('roleProfile', 'data', 'locations')
        );
    }


    /**
     * Business Profile Save / Update
     */
    public function update(Request $request)
    {
        $validated = $request->validate([

            'business_name' => [
                'required',
                'string',
                'max:150',
            ],

            'business_type' => [
                'required',
                'in:sole_proprietorship,partnership,company,online_business,manufacturer,service_provider,other',
            ],

            'business_category' => [
                'nullable',
                'string',
                'max:120',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'owner_name' => [
                'nullable',
                'string',
                'max:120',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],

            'established_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:' . date('Y'),
            ],

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'facebook_url' => [
                'nullable',
                'url',
                'max:255',
            ],

            'business_status' => [
                'required',
                'in:operating,starting,temporarily_closed',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'remove_logo' => [
                'nullable',
                'boolean',
            ],

            'remove_cover_image' => [
                'nullable',
                'boolean',
            ],

        ], [

            'business_name.required' => 'ব্যবসার নাম লিখুন।',
            'business_type.required' => 'ব্যবসার ধরন নির্বাচন করুন।',
            'business_type.in' => 'সঠিক ব্যবসার ধরন নির্বাচন করুন।',
            'email.email' => 'সঠিক ইমেইল ঠিকানা লিখুন।',
            'location_id.exists' => 'সঠিক অবস্থান নির্বাচন করুন।',
            'website.url' => 'ওয়েবসাইটের সঠিক URL লিখুন।',
            'facebook_url.url' => 'Facebook পেজের সঠিক URL লিখুন।',
            'logo.image' => 'সঠিক লোগো ছবি নির্বাচন করুন।',
            'cover_image.image' => 'সঠিক কভার ছবি নির্বাচন করুন।',

        ]);


        $roleProfile = $this->getRoleProfile();

        // আগের JSON Data সংরক্ষণ
        $data = $roleProfile->data ?? [];

        $oldLogo = $data['logo'] ?? null;
        $oldCoverImage = $data['cover_image'] ?? null;


        // Form-এর Business Information
        $profileData = Arr::only($validated, [
            'business_name',
            'business_type',
            'business_category',
            'description',
            'owner_name',
            'phone',
            'email',
            'address',
            'location_id',
            'established_year',
            'website',
            'facebook_url',
            'business_status',
        ]);


        // Existing Image Path
        $profileData['logo'] = $oldLogo;
        $profileData['cover_image'] = $oldCoverImage;


        // Logo Remove
        if ($request->boolean('remove_logo')) {
            $profileData['logo'] = null;
        }


        // Cover Image Remove
        if ($request->boolean('remove_cover_image')) {
            $profileData['cover_image'] = null;
        }


        // New Logo Upload
        if ($request->hasFile('logo')) {

            $profileData['logo'] = $request->file('logo')
                ->store('entrepreneur/business-profiles/logos', 'public');
        }


        // New Cover Image Upload
        if ($request->hasFile('cover_image')) {

            $profileData['cover_image'] = $request->file('cover_image')
                ->store('entrepreneur/business-profiles/covers', 'public');
        }


        // আগের Data-এর অন্যান্য Key অক্ষত থাকবে
        $roleProfile->data = array_merge(
            $data,
            $profileData
        );

        $roleProfile->save();


        // নতুন Data Save হওয়ার পর পুরোনো ছবি মুছে ফেলা
        if (
            $oldLogo &&
            $oldLogo !== $profileData['logo']
        ) {
            Storage::disk('public')->delete($oldLogo);
        }


        if (
            $oldCoverImage &&
            $oldCoverImage !== $profileData['cover_image']
        ) {
            Storage::disk('public')->delete($oldCoverImage);
        }


        return redirect()
            ->route('dashboard.entrepreneur.business-profile.edit')
            ->with('success', 'ব্যবসার প্রোফাইল সফলভাবে সংরক্ষণ করা হয়েছে।');
    }
}
