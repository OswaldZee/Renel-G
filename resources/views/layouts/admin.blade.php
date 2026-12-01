<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>@yield('title', 'Dashboard') · Renel Foundation</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="min-h-screen bg-[#f5f5f5] text-charcoal antialiased">
<div class="min-h-screen lg:grid lg:grid-cols-[250px_1fr]" x-data="{ sidebar: false }">
    <div x-cloak x-show="sidebar" @click="sidebar = false" class="fixed inset-0 z-30 bg-forest/40 lg:hidden"></div>
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-40 flex w-[270px] flex-col bg-forest-deep text-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:w-auto">
        <div class="flex h-[78px] items-center justify-between border-b border-white/10 px-6"><a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-full border border-gold/70 font-editorial text-lg text-gold">R</span><span><span class="block text-xs font-bold tracking-[.13em]">RENEL GHANA</span><span class="text-[.6rem] uppercase tracking-[.22em] text-white/50">Administration</span></span></a><button @click="sidebar = false" class="lg:hidden" aria-label="Close menu"><i data-lucide="x" class="h-5 w-5"></i></button></div>
        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-6" aria-label="Admin navigation">
            @can('dashboard.view')<a href="{{ route('admin.dashboard') }}" class="admin-link"><i data-lucide="layout-dashboard" class="h-4 w-4"></i>Overview</a>@endcan
            @can('projects.manage')<a href="{{ route('admin.projects.index') }}" class="admin-link"><i data-lucide="folder-kanban" class="h-4 w-4"></i>Projects</a>@endcan
            @can('content.manage')<a href="{{ route('admin.stories.index') }}" class="admin-link"><i data-lucide="file-text" class="h-4 w-4"></i>Stories & news</a>@endcan
            @can('impact.manage')<a href="{{ route('admin.impact-statistics.index') }}" class="admin-link"><i data-lucide="chart-no-axes-column-increasing" class="h-4 w-4"></i>Impact figures</a>@endcan
            @can('content.manage')<a href="{{ route('admin.content.index','focus-areas') }}" class="admin-link"><i data-lucide="book-open" class="h-4 w-4"></i>Content library</a>@endcan
            @can('media.manage')<a href="{{ route('admin.media.index') }}" class="admin-link"><i data-lucide="image" class="h-4 w-4"></i>Media library</a>@endcan
            @can('donations.manage')<a href="{{ route('admin.donations.index') }}" class="admin-link"><i data-lucide="credit-card" class="h-4 w-4"></i>Donations</a>@endcan
            @can('enquiries.manage')<a href="{{ route('admin.enquiries.index') }}" class="admin-link"><i data-lucide="message-square" class="h-4 w-4"></i>Enquiries & newsletter</a>@endcan
            @can('settings.manage')<a href="{{ route('admin.settings.edit') }}" class="admin-link"><i data-lucide="settings" class="h-4 w-4"></i>Website settings</a>@endcan
            @can('settings.manage')<a href="{{ route('admin.menus.edit') }}" class="admin-link"><i data-lucide="list-tree" class="h-4 w-4"></i>Navigation menus</a>@endcan
            @can('users.manage')<a href="{{ route('admin.users.index') }}" class="admin-link"><i data-lucide="users" class="h-4 w-4"></i>Administrators</a>@endcan
        </nav>
        <div class="border-t border-white/10 p-4"><a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-white/60 hover:text-white">View public website</a><form action="{{ route('logout') }}" method="post">@csrf<button class="flex w-full items-center gap-2 px-3 py-2 text-xs text-white/60 hover:text-white"><i data-lucide="log-out" class="h-4 w-4"></i>Sign out</button></form></div>
    </aside>
    <div class="min-w-0">
        <header class="flex h-[78px] items-center justify-between border-b border-forest/10 bg-white px-5 sm:px-8"><div class="flex items-center gap-3"><button @click="sidebar = true" class="grid h-10 w-10 place-items-center border border-forest/15 text-forest lg:hidden" aria-label="Open menu"><i data-lucide="menu" class="h-5 w-5"></i></button><div><p class="eyebrow !text-[.62rem]">Renel Ghana Foundation</p><p class="mt-1 text-sm font-semibold text-forest">@yield('page_title', 'Dashboard')</p></div></div><div class="text-right"><p class="text-sm font-semibold text-forest">{{ auth()->user()->name }}</p><p class="text-xs text-charcoal/45">{{ auth()->user()->roles->first()?->label ?: 'Administrator' }}</p></div></header>
        @if(session('success') || $errors->any())
            <div class="px-5 pt-5 sm:px-8">
                @if(session('success'))<div class="border border-emerald/20 bg-[#f1f1f1] px-5 py-3 text-sm text-forest">{{ session('success') }}</div>@endif
                @if($errors->any())<div class="mt-2 border border-[#ff8a00]/25 bg-[#fff1e2] px-5 py-3 text-sm text-[#333333]">{{ $errors->first() }}</div>@endif
            </div>
        @endif
        <main class="p-5 sm:p-8">@yield('content')</main>
    </div>
</div>
</body>
</html>
