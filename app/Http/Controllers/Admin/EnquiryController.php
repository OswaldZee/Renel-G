<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index()
    {
        return view('admin.enquiries.index', [
            'contacts' => ContactMessage::latest()->paginate(15, ['*'], 'contacts'),
            'volunteers' => VolunteerApplication::latest()->paginate(15, ['*'], 'volunteers'),
            'partnerships' => PartnershipEnquiry::latest()->paginate(15, ['*'], 'partnerships'),
            'subscribers' => NewsletterSubscriber::latest()->paginate(30, ['*'], 'subscribers'),
        ]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $models = ['contact' => ContactMessage::class, 'volunteer' => VolunteerApplication::class, 'partnership' => PartnershipEnquiry::class];
        abort_unless(isset($models[$type]), 404);
        $record = $models[$type]::findOrFail($id);
        $data = $request->validate(['status' => ['required', Rule::in(['new', 'in_review', 'contacted', 'resolved', 'declined'])], 'internal_notes' => ['nullable', 'string', 'max:5000']]);
        $record->update($data);
        AuditLog::create(['user_id' => auth()->id(), 'action' => $type.'.enquiry.updated', 'subject_type' => $models[$type], 'subject_id' => $id, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Enquiry updated.');
    }

    public function exportSubscribers()
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Email', 'Subscribed at', 'Unsubscribed at']);
            NewsletterSubscriber::orderBy('id')->chunk(500, function ($subscribers) use ($output): void {
                foreach ($subscribers as $subscriber) fputcsv($output, [$subscriber->email, $subscriber->consent_at?->toIso8601String(), $subscriber->unsubscribed_at?->toIso8601String()]);
            });
            fclose($output);
        }, 'newsletter-subscribers.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
