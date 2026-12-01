<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationTransaction;
use App\Models\Donor;
use App\Services\Payments\DonationVerificationService;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Support\Recaptcha;

class DonationController extends Controller
{
    public function store(Request $request, PaymentGatewayManager $gateways)
    {
        Recaptcha::verify($request, 'donation');
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'currency' => ['required', 'in:GHS,USD,GBP,EUR'],
            'frequency' => ['required', 'in:one_time'],
            'project_id' => ['nullable', Rule::exists('projects', 'id')->where(fn ($query) => $query->where('status', '!=', 'draft')->whereNotNull('published_at')->where('published_at', '<=', now()))],
            'purpose' => ['nullable', 'string', 'max:190'],
            'name' => ['nullable', 'required_unless:anonymous,1', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50'],
            'anonymous' => ['nullable', 'boolean'],
        ]);
        $gatewayName = $gateways->defaultGateway();
        if (! $gateways->configured($gatewayName)) return back()->withInput()->withErrors(['payment' => 'Online payments are not configured yet. Please contact the foundation to discuss a contribution.']);

        $donor = null;
        if (! ($data['anonymous'] ?? false)) {
            $donor = Donor::firstOrCreate(['email' => Str::lower($data['email'])], ['name' => $data['name'], 'phone' => $data['phone'] ?? null]);
            $donor->fill(array_filter(['name' => $data['name'] ?? null, 'phone' => $data['phone'] ?? null]))->save();
        }
        $reference = 'RGF-'.Str::upper(Str::random(22));
        $donation = Donation::create([
            'donor_id' => $donor?->id,
            'project_id' => $data['project_id'] ?? null,
            'checkout_email' => Str::lower($data['email']),
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'frequency' => 'one_time',
            'purpose' => $data['purpose'] ?? null,
            'gateway' => $gatewayName,
            'reference' => $reference,
            'status' => 'pending',
            'is_anonymous' => (bool) ($data['anonymous'] ?? false),
        ]);
        DonationTransaction::create(['donation_id' => $donation->id, 'gateway' => $gatewayName, 'reference' => $reference, 'status' => 'pending', 'amount' => $donation->amount, 'currency' => $donation->currency]);

        try {
            return redirect()->away($gateways->for($gatewayName)->initialize($donation));
        } catch (\Throwable $exception) {
            $donation->update(['status' => 'failed']);
            $donation->transactions()->update(['status' => 'failed']);
            Log::error('Donation checkout initialization failed.', ['donation_id' => $donation->id, 'exception' => $exception->getMessage()]);
            return redirect()->route('donations.status', $reference)->with('payment_error', 'The payment provider could not start checkout. Your bank has not been charged. You may try again later.');
        }
    }

    public function callback(Request $request, PaymentGatewayManager $gateways, DonationVerificationService $verification)
    {
        $reference = (string) ($request->query('reference') ?: $request->query('tx_ref'));
        $providerTransactionId = $request->query('transaction_id');
        if (! $reference) return redirect()->route('donate')->withErrors(['payment' => 'Payment could not be verified. Please contact the foundation with your transaction reference.']);

        try {
            $donation = Donation::where('reference', $reference)->firstOrFail();
            $gatewayName = $donation->gateway;
            if (! $gateways->configured($gatewayName)) throw new \RuntimeException('Payment gateway credentials are unavailable.');
            $donation = $verification->confirm($gatewayName, $reference, $providerTransactionId ? (string) $providerTransactionId : null);
            return redirect()->route('donations.status', $donation->reference);
        } catch (\Throwable $exception) {
            Log::warning('Donation return could not be verified.', ['reference' => $reference, 'exception' => $exception->getMessage()]);
            return redirect()->route('donations.status', $reference)->with('payment_error', 'Payment is still awaiting provider verification. We will update this status when we receive confirmation.');
        }
    }

    public function webhook(Request $request, string $gateway, PaymentGatewayManager $gateways, DonationVerificationService $verification)
    {
        if (! $gateways->configured($gateway)) abort(404);
        $adapter = $gateways->for($gateway);
        if (! $adapter->validWebhook($request->getContent(), $request->headers->all())) abort(401);
        $payload = $request->all();
        $data = $gateway === 'paystack' ? ($payload['data'] ?? []) : ($payload['data'] ?? []);
        if ($gateway === 'paystack' && ($payload['event'] ?? '') !== 'charge.success') return response()->noContent();
        $reference = (string) ($gateway === 'paystack' ? ($data['reference'] ?? '') : ($data['tx_ref'] ?? ''));
        $providerId = $gateway === 'paystack' ? null : (isset($data['id']) ? (string) $data['id'] : null);
        if (! $reference) return response()->noContent();

        try { $verification->confirm($gateway, $reference, $providerId); }
        catch (\Throwable $exception) { Log::warning('Payment webhook verification failed.', ['gateway' => $gateway, 'reference' => $reference, 'exception' => $exception->getMessage()]); }
        return response()->noContent();
    }

    public function status(string $reference)
    {
        $donation = Donation::with(['project'])->where('reference', $reference)->firstOrFail();
        return view('pages.donation-status', compact('donation'));
    }
}
