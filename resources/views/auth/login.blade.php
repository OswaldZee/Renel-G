<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Administrator sign in | Renel Ghana Foundation</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="grid min-h-screen bg-ivory lg:grid-cols-[1fr_.8fr]">
    <div class="hidden bg-forest p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid h-12 w-12 place-items-center rounded-full border border-gold/70 font-editorial text-xl text-gold">R</span><span class="text-xs font-bold tracking-[.15em]">RENEL GHANA<br><span class="text-[.62rem] font-normal uppercase tracking-[.24em] text-white/55">Foundation</span></span></a>
        <div class="max-w-xl"><p class="eyebrow !text-gold">Administration</p><p class="mt-4 font-editorial text-5xl leading-tight">A considered space for the work behind the mission.</p></div>
        <p class="text-xs text-white/45">Secure access for authorized foundation staff.</p>
    </div>
    <main class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-[.15em] text-forest">Return to the public site</a>
            <p class="eyebrow mt-12">Administrator access</p><h1 class="mt-3 text-4xl text-forest">Welcome back.</h1><p class="mt-3 text-sm text-charcoal/60">Sign in to manage the website.</p>
            @if(session('success'))<p class="mt-5 bg-[#f1f1f1] p-3 text-sm text-forest">{{ session('success') }}</p>@endif
            @if($errors->any())<div class="mt-5 bg-[#fff1e2] p-3 text-sm text-[#333333]">{{ $errors->first() }}</div>@endif
            <form action="{{ route('login.store') }}" method="post" class="mt-8 grid gap-5">
                @csrf
                <div><label class="form-label" for="email">Email address</label><input id="email" type="email" name="email" required autocomplete="username" autofocus value="{{ old('email') }}" class="form-input"></div>
                <div><label class="form-label" for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password" class="form-input"></div>
                <label class="flex items-center gap-2 text-xs text-charcoal/60"><input type="checkbox" name="remember" value="1" class="accent-forest">Remember this device</label>
                <button class="bg-forest px-6 py-4 text-sm font-bold text-white hover:bg-emerald hover:text-black">Sign in securely</button>
            </form>
            <a href="{{ route('password.request') }}" class="mt-5 block text-sm font-semibold text-brand-orange-dark">Forgot your password?</a>
            <p class="mt-10 border-t border-forest/10 pt-5 text-xs leading-5 text-charcoal/45">Access is limited to authorized users. New accounts are created from the server command line or by an authorized administrator.</p>
        </div>
    </main>
</body></html>
