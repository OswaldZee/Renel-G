@extends('layouts.admin')
@section('title', 'Donations')
@section('page_title', 'Donations')
@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><p class="eyebrow">Finance and giving</p><h1 class="mt-2 text-3xl text-forest">Donation records</h1><p class="mt-2 text-sm text-charcoal/55">A donation is successful only after server-side provider verification.</p></div><a href="{{ route('admin.donations.export',request()->query()) }}" class="inline-flex items-center gap-2 border border-forest/15 bg-white px-5 py-3 text-sm font-bold text-forest"><i data-lucide="download" class="h-4 w-4"></i>Export CSV</a></div>
<form method="get" class="mt-6 grid gap-3 border border-forest/10 bg-white p-4 sm:grid-cols-2 xl:grid-cols-6">
    <div><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-input"><option value="">All statuses</option>@foreach(['pending','successful','failed','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
    <div><label class="form-label" for="from">From</label><input id="from" name="from" type="date" value="{{ request('from') }}" class="form-input"></div>
    <div><label class="form-label" for="to">To</label><input id="to" name="to" type="date" value="{{ request('to') }}" class="form-input"></div>
    <div><label class="form-label" for="project">Project</label><select id="project" name="project" class="form-input"><option value="">All projects</option>@foreach($projects as $project)<option value="{{ $project->id }}" @selected((string) request('project')===(string) $project->id)>{{ $project->title }}</option>@endforeach</select></div>
    <div><label class="form-label" for="donor">Donor search</label><input id="donor" name="donor" value="{{ request('donor') }}" placeholder="Name or email" class="form-input"></div>
    <div class="flex items-end"><button class="w-full bg-forest px-5 py-[.9rem] text-sm font-semibold text-white">Apply filters</button></div>
</form>
<div class="mt-5 overflow-x-auto border border-forest/10 bg-white"><table class="w-full min-w-[900px] text-left text-sm"><thead class="bg-ivory text-[.65rem] uppercase tracking-wider text-charcoal/50"><tr><th class="px-4 py-3">Date / reference</th><th class="px-4 py-3">Donor</th><th class="px-4 py-3">Purpose / project</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Gateway</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-forest/5">
@forelse($donations as $donation)
    <tr>
        <td class="px-4 py-4"><p class="text-xs text-charcoal/50">{{ $donation->created_at->format('M j, Y · H:i') }}</p><p class="mt-1 font-mono text-xs text-forest">{{ $donation->reference }}</p>@foreach($donation->transactions as $transaction)<details class="mt-2"><summary class="cursor-pointer text-xs text-brand-orange-dark">Transaction details</summary><div class="mt-2 space-y-1 border-l-2 border-forest/15 pl-3 text-xs text-charcoal/55"><p>Provider: {{ ucfirst($transaction->gateway) }}</p><p>Transaction status: {{ ucfirst($transaction->status) }}</p>@if(data_get($transaction->gateway_response,'id'))<p>Provider ID: {{ data_get($transaction->gateway_response,'id') }}</p>@endif @if($transaction->verified_at)<p>Checked: {{ $transaction->verified_at->format('M j, Y · H:i') }}</p>@endif</div></details>@endforeach</td>
        <td class="px-4 py-4">{{ $donation->is_anonymous ? 'Anonymous' : ($donation->donor?->name ?: '—') }}@unless($donation->is_anonymous)<p class="mt-1 text-xs text-charcoal/45">{{ $donation->donor?->email }}</p>@endunless</td>
        <td class="px-4 py-4">{{ $donation->project?->title ?: ($donation->purpose ?: 'General fund') }}</td>
        <td class="px-4 py-4 font-semibold text-forest">{{ $donation->currency }} {{ number_format((float)$donation->amount,2) }}<p class="mt-1 text-xs font-normal text-charcoal/45">{{ str_replace('_',' ',$donation->frequency) }}</p></td>
        <td class="px-4 py-4 text-xs capitalize text-charcoal/55">{{ $donation->gateway ?: '—' }}</td>
        <td class="px-4 py-4"><span class="status-pill status-{{ $donation->status }}">{{ ucfirst($donation->status) }}</span></td>
    </tr>
@empty
    <tr><td colspan="6" class="px-4 py-14 text-center text-sm text-charcoal/50">No donation records match these filters.</td></tr>
@endforelse
</tbody></table></div><div class="mt-5">{{ $donations->links() }}</div>
@endsection
