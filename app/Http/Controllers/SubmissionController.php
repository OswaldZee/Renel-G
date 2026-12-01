<?php

namespace App\Http\Controllers;

use App\Mail\BrandedNotification;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\VolunteerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Support\Recaptcha;
use App\Services\BrevoNewsletterService;

class SubmissionController extends Controller
{
    public function contact(Request $request): RedirectResponse
    {
        Recaptcha::verify($request, 'contact');
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'email' => ['required', 'email:rfc', 'max:190'], 'phone' => ['nullable', 'string', 'max:50'], 'subject' => ['nullable', 'string', 'max:190'], 'message' => ['required', 'string', 'min:10', 'max:5000'], 'website' => ['prohibited']]);
        $submission = ContactMessage::create($data);
        $this->notify('New contact message', 'emails.notification', ['title' => 'A visitor sent a message', 'body' => $submission->message, 'details' => ['Name' => $submission->name, 'Email' => $submission->email, 'Subject' => $submission->subject ?: 'General enquiry']]);
        return back()->with('success', 'Thank you for reaching out. Your message has been received.')->with('track_event', 'contact_submission');
    }

    public function volunteer(Request $request): RedirectResponse
    {
        Recaptcha::verify($request, 'volunteer');
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'email' => ['required', 'email:rfc', 'max:190'], 'phone' => ['nullable', 'string', 'max:50'], 'interest' => ['required', 'string', 'max:190'], 'location' => ['nullable', 'string', 'max:190'], 'experience' => ['nullable', 'string', 'max:3000'], 'availability' => ['nullable', 'string', 'max:190'], 'website' => ['prohibited']]);
        $application = VolunteerApplication::create($data);
        $this->notify('New volunteer application', 'emails.notification', ['title' => 'A volunteer application was received', 'body' => $application->interest, 'details' => ['Name' => $application->name, 'Email' => $application->email, 'Location' => $application->location ?: 'Not provided']]);
        $this->notify($application->email, 'emails.notification', ['title' => 'Thank you for offering your time', 'body' => 'We have received your volunteer application and will be in touch if there is a suitable opportunity.', 'details' => ['Interest area' => $application->interest]], true);
        return back()->with('success', 'Thank you. Your volunteer application has been received.')->with('track_event', 'volunteer_submission');
    }

    public function partnership(Request $request): RedirectResponse
    {
        Recaptcha::verify($request, 'partnership');
        $data = $request->validate(['organization' => ['nullable', 'string', 'max:190'], 'name' => ['required', 'string', 'max:150'], 'email' => ['required', 'email:rfc', 'max:190'], 'phone' => ['nullable', 'string', 'max:50'], 'collaboration_type' => ['nullable', 'string', 'max:190'], 'message' => ['required', 'string', 'min:10', 'max:5000'], 'website' => ['prohibited']]);
        $enquiry = PartnershipEnquiry::create($data);
        $this->notify('New partnership enquiry', 'emails.notification', ['title' => 'A partnership enquiry was received', 'body' => $enquiry->message, 'details' => ['Name' => $enquiry->name, 'Organization' => $enquiry->organization ?: 'Not provided', 'Email' => $enquiry->email]]);
        $this->notify($enquiry->email, 'emails.notification', ['title' => 'Thank you for exploring a partnership', 'body' => 'We have received your enquiry and appreciate your interest in working with Renel Ghana Foundation.', 'details' => ['Collaboration' => $enquiry->collaboration_type ?: 'Not specified']], true);
        return back()->with('success', 'Thank you. Your partnership enquiry has been received.')->with('track_event', 'partnership_submission');
    }

    public function newsletter(Request $request): RedirectResponse
    {
        Recaptcha::verify($request, 'newsletter');
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:190'], 'consent' => ['accepted'], 'website' => ['prohibited']]);
        $subscriber = NewsletterSubscriber::updateOrCreate(['email' => Str::lower($data['email'])], ['unsubscribe_token' => Str::random(48), 'consent_at' => now(), 'unsubscribed_at' => null]);
        app(BrevoNewsletterService::class)->subscribe($subscriber->email);
        $this->notify($subscriber->email, 'emails.notification', ['title' => 'You are subscribed to Renel updates', 'body' => 'Thank you for staying connected. You can unsubscribe at any time using the link below.', 'details' => ['Unsubscribe' => route('newsletter.unsubscribe', $subscriber->unsubscribe_token)]], true);
        return back()->with('success', 'You are subscribed. Thank you for staying connected.')->with('track_event', 'newsletter_subscription');
    }

    public function unsubscribe(string $token): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::where('unsubscribe_token', $token)->firstOrFail();
        $subscriber->update(['unsubscribed_at' => now()]);
        app(BrevoNewsletterService::class)->unsubscribe($subscriber->email);
        return redirect()->route('home')->with('success', 'You have been unsubscribed from foundation updates.');
    }

    private function notify(string $recipient, string $view, array $data, bool $external = false): void
    {
        $address = $external ? $recipient : (config('foundation.notification_email') ?: config('mail.from.address'));
        if (! $address) return;
        try {
            Mail::to($address)->send(new BrandedNotification($view, $data, $external ? 'Thank you for contacting Renel Ghana Foundation' : ($data['title'] ?? 'Website notification')));
        } catch (\Throwable $exception) {
            Log::warning('Foundation notification email could not be sent.', ['recipient' => $address, 'exception' => $exception->getMessage()]);
        }
    }
}
