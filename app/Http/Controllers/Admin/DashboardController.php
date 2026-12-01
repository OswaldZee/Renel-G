<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\Project;
use App\Models\VolunteerApplication;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalDonations' => Donation::where('status', 'successful')->count(),
            'donationTotal' => Donation::where('status', 'successful')->sum('amount'),
            'totalDonors' => Donation::where('status', 'successful')->distinct('donor_id')->count('donor_id'),
            'totalProjects' => Project::count(),
            'activeProjects' => Project::where('status', 'active')->count(),
            'volunteers' => VolunteerApplication::count(),
            'subscribers' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
            'recentDonations' => Donation::with('donor')->latest()->take(6)->get(),
            'recentEnquiries' => ContactMessage::latest()->take(5)->get(),
            'openPartnerships' => PartnershipEnquiry::where('status', 'new')->count(),
        ]);
    }
}
