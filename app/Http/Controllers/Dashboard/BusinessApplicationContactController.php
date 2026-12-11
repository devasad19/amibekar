<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BusinessApplication;

class BusinessApplicationContactController extends Controller
{
    public function show(BusinessApplication $businessApplication)
    {
        // আবেদনটি বর্তমান লগইন করা ব্যবহারকারীর কি না
        abort_unless(
            $businessApplication->user_id === auth()->id(),
            403
        );

        // আবেদন গৃহীত না হলে যোগাযোগের তথ্য দেখানো যাবে না
        abort_unless(
            $businessApplication->status === 'accepted',
            403,
            'আপনার আবেদন এখনো গৃহীত হয়নি।'
        );

        $businessPost = $businessApplication->businessPost;

        // পোস্টটি Soft Deleted হলে তথ্য দেখানো হবে না
        abort_if(!$businessPost, 404);

        return view(
            'dashboard.business-applications.contact',
            compact('businessApplication', 'businessPost')
        );
    }
}
