<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Password help | Renel Ghana Foundation</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="grid min-h-screen place-items-center bg-ivory px-5 py-12">
    <main class="w-full max-w-md border border-forest/10 bg-white p-8">
        <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-wider text-forest">Return to sign in</a>
        <p class="eyebrow mt-10">Account access</p><h1 class="mt-3 text-3xl text-forest">Reset your password</h1>
        <p class="mt-3 text-sm leading-6 text-charcoal/60">Enter your administrator email and we will send a secure reset link if the account exists.</p>
        @if(session('success'))<p class="mt-5 bg-[#f1f1f1] p-3 text-sm text-forest">{{ session('success') }}</p>@endif
        @if(session('error'))<p class="mt-5 bg-[#fff1e2] p-3 text-sm text-[#333333]">{{ session('error') }}</p>@endif
        @if($errors->any())<p class="mt-5 bg-[#fff1e2] p-3 text-sm text-[#333333]">{{ $errors->first() }}</p>@endif
        <form action="{{ route('password.email') }}" method="post" class="mt-7">
            @csrf
            <label class="form-label" for="email">Administrator email</label><input id="email" type="email" name="email" required autocomplete="email" class="form-input">
            <button class="mt-5 w-full bg-forest px-5 py-3.5 text-sm font-bold text-white">Send reset link</button>
        </form>
    </main>
</body></html>
