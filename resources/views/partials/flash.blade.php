@if(session('success') || $errors->any())
    <div class="container-shell pt-5" aria-live="polite">
        @if(session('success'))
            <div class="flex items-start gap-3 border border-emerald/20 bg-[#f1f1f1] px-5 py-4 text-sm text-forest"><i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0"></i><p>{{ session('success') }}</p></div>
        @endif
        @if($errors->any())
            <div class="mt-3 border border-[#ff8a00]/25 bg-[#fff1e2] px-5 py-4 text-sm text-[#333333]"><p class="font-semibold">Please review the following:</p><ul class="mt-2 list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
    </div>
@endif
