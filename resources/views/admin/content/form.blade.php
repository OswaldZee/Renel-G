@extends('layouts.admin')
@section('title', $record->exists ? 'Edit '.$definition['label'] : 'Add '.$definition['label'])
@section('page_title', 'Content library')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.content.index',$type) }}" class="text-xs font-semibold text-brand-orange-dark"> All {{ strtolower($definition['label']) }}</a>
    <h1 class="mt-2 text-3xl text-forest">{{ $record->exists ? 'Edit item' : 'Add item' }}</h1>
</div>
<form action="{{ $record->exists ? route('admin.content.update',[$type,$record->id]) : route('admin.content.store',$type) }}" method="post" class="max-w-3xl border border-forest/10 bg-white p-5 sm:p-8">
    @csrf @if($record->exists) @method('put') @endif
    <div class="grid gap-5 md:grid-cols-2">
        @foreach($definition['fields'] as $key => [$label, $kind, $required])
            <div @if($kind === 'textarea') class="md:col-span-2" @endif>
                @if($kind === 'checkbox')
                    <label class="flex items-center gap-3 text-sm font-semibold text-forest"><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $record->$key ?? false)) class="accent-forest">{{ $label }}</label>
                @else
                    <label class="form-label" for="field-{{ $key }}">{{ $label }} @if($required)*@endif</label>
                    @if($kind === 'textarea')
                        <textarea id="field-{{ $key }}" name="{{ $key }}" rows="{{ $key === 'body' ? 14 : 5 }}" @required($required) class="form-input">{{ old($key, $record->$key ?? '') }}</textarea>
                    @else
                        <input id="field-{{ $key }}" name="{{ $key }}" type="{{ in_array($kind, ['url','number']) ? $kind : 'text' }}" value="{{ old($key, $record->$key ?? '') }}" @required($required) @if($kind === 'number') min="0" max="9999" @endif class="form-input">
                    @endif
                @endif
            </div>
        @endforeach
        <fieldset class="grid gap-4 border-t border-forest/10 pt-5 md:col-span-2 md:grid-cols-2">
            <legend class="form-label px-2">Search and social metadata</legend>
            <div><label for="seo_title" class="form-label">SEO title</label><input id="seo_title" name="seo_title" maxlength="190" value="{{ old('seo_title',$seo?->title ?? '') }}" class="form-input"></div>
            <div><label for="canonical_url" class="form-label">Canonical URL</label><input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url',$seo?->canonical_url ?? '') }}" class="form-input"></div>
            <div class="md:col-span-2"><label for="seo_description" class="form-label">Meta description</label><textarea id="seo_description" name="seo_description" maxlength="300" rows="2" class="form-input">{{ old('seo_description',$seo?->description ?? '') }}</textarea></div>
            <div><label for="focus_keywords" class="form-label">Focus keywords</label><input id="focus_keywords" name="focus_keywords" value="{{ old('focus_keywords',$seo?->focus_keywords ?? '') }}" class="form-input"></div>
            <div><label for="og_image" class="form-label">Open Graph image URL</label><input id="og_image" type="url" name="og_image" value="{{ old('og_image',$seo?->og_image ?? '') }}" class="form-input"></div>
            <label class="flex items-center gap-3 text-sm text-forest"><input type="checkbox" name="no_index" value="1" @checked(old('no_index',$seo?->no_index ?? false)) class="accent-forest">Hide this item from search engines</label>
        </fieldset>
        <div class="flex gap-3 border-t border-forest/10 pt-5 md:col-span-2">
            <button class="inline-flex items-center gap-2 bg-forest px-6 py-3 text-sm font-bold text-white"><i data-lucide="save" class="h-4 w-4"></i>Save item</button>
            <a href="{{ route('admin.content.index',$type) }}" class="border border-forest/15 px-6 py-3 text-sm font-semibold text-forest">Cancel</a>
        </div>
    </div>
</form>
@endsection
