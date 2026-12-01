@extends('layouts.admin')
@section('title', 'Navigation menus')
@section('page_title', 'Navigation menus')
@section('content')
<div><p class="eyebrow">Public website</p><h1 class="mt-2 text-3xl text-forest">Navigation and footer links</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-charcoal/55">Add links as <code class="text-forest">Label|/path</code>. Put child links on the next lines with two spaces and a dash. External links must use HTTPS. The footer list appears under Explore.</p></div>
<form action="{{ route('admin.menus.update') }}" method="post" class="mt-7 max-w-4xl border border-forest/10 bg-white p-5 sm:p-8">@csrf @method('put')
    <div><label for="primary_menu" class="form-label">Primary navigation</label><textarea id="primary_menu" name="primary_menu" rows="16" required class="form-input font-mono text-sm">{{ old('primary_menu',$primaryMenu) }}</textarea><p class="mt-1 text-xs text-charcoal/45">Up to 24 links. The Donate and Contact buttons remain visible beside the menu.</p></div>
    <div class="mt-6"><label for="footer_menu" class="form-label">Footer Explore links</label><textarea id="footer_menu" name="footer_menu" rows="8" required class="form-input font-mono text-sm">{{ old('footer_menu',$footerMenu) }}</textarea><p class="mt-1 text-xs text-charcoal/45">Up to 24 links.</p></div>
    <button class="mt-7 inline-flex items-center gap-2 bg-forest px-6 py-3 text-sm font-bold text-white"><i data-lucide="save" class="h-4 w-4"></i>Save menus</button>
</form>
@endsection
