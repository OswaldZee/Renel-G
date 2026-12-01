@extends('layouts.admin')
@section('title', $story->exists ? 'Edit story' : 'New story')
@section('page_title', 'Stories & news')
@section('content')
<div class="mb-6"><a href="{{ route('admin.stories.index') }}" class="text-xs font-semibold text-brand-orange-dark"> All stories</a><h1 class="mt-2 text-3xl text-forest">{{ $story->exists ? 'Edit story' : 'Create a story' }}</h1></div>
<form action="{{ $story->exists ? route('admin.stories.update',$story) : route('admin.stories.store') }}" method="post" enctype="multipart/form-data" class="max-w-5xl border border-forest/10 bg-white p-5 sm:p-8">
    @csrf @if($story->exists) @method('put') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div><label class="form-label" for="title">Title *</label><input id="title" name="title" required value="{{ old('title',$story->title) }}" class="form-input"></div>
        <div><label class="form-label" for="slug">URL slug (optional)</label><input id="slug" name="slug" value="{{ old('slug',$story->slug) }}" class="form-input"></div>
        <div><label class="form-label" for="category">Category</label><select id="category" name="post_category_id" class="form-input"><option value="">News & updates</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('post_category_id',$story->post_category_id)===$category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div><label class="form-label" for="image">Featured image (optional, max 5 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">@if($story->featured_image_url)<img src="{{ $story->featured_image_url }}" alt="Current story image" class="mt-3 h-32 w-48 object-cover">@endif</div>
        <div class="md:col-span-2"><label class="form-label" for="excerpt">Short description</label><textarea id="excerpt" name="excerpt" rows="3" class="form-input">{{ old('excerpt',$story->excerpt) }}</textarea></div>
        <div class="md:col-span-2"><label class="form-label" for="body">Article content</label><textarea id="body" name="body" rows="15" class="form-input">{{ old('body',$story->body) }}</textarea></div>
        <div><label class="form-label" for="image_alt">Image alt text</label><input id="image_alt" name="image_alt" value="{{ old('image_alt',$story->image_alt) }}" class="form-input"></div>
        <label class="flex items-center gap-3 text-sm text-forest"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$story->is_published)) class="accent-forest">Publish this story</label>
    </div>
    <fieldset class="mt-7 grid gap-5 border-t border-forest/10 pt-6 md:grid-cols-2">
        <legend class="form-label px-2">Search and social metadata</legend>
        <div><label class="form-label" for="seo_title">SEO title</label><input id="seo_title" name="seo_title" maxlength="190" value="{{ old('seo_title',$story->seoMetadata?->title ?? $story->seo_title) }}" class="form-input"></div>
        <div><label class="form-label" for="canonical_url">Canonical URL</label><input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url',$story->seoMetadata?->canonical_url) }}" class="form-input"></div>
        <div class="md:col-span-2"><label class="form-label" for="seo_description">Meta description</label><textarea id="seo_description" name="seo_description" maxlength="300" rows="2" class="form-input">{{ old('seo_description',$story->seoMetadata?->description ?? $story->seo_description) }}</textarea></div>
        <div><label class="form-label" for="focus_keywords">Focus keywords</label><input id="focus_keywords" name="focus_keywords" value="{{ old('focus_keywords',$story->seoMetadata?->focus_keywords) }}" class="form-input"></div>
        <div><label class="form-label" for="og_image">Open Graph image URL</label><input id="og_image" type="url" name="og_image" value="{{ old('og_image',$story->seoMetadata?->og_image) }}" class="form-input"></div>
        <label class="flex items-center gap-3 text-sm text-forest"><input type="checkbox" name="no_index" value="1" @checked(old('no_index',$story->seoMetadata?->no_index ?? false)) class="accent-forest">Hide this story from search engines</label>
    </fieldset>
    <div class="mt-7 flex flex-wrap gap-3 border-t border-forest/10 pt-6"><button class="inline-flex items-center gap-2 bg-forest px-6 py-3 text-sm font-bold text-white"><i data-lucide="save" class="h-4 w-4"></i>Save story</button><a href="{{ route('admin.stories.index') }}" class="border border-forest/15 px-6 py-3 text-sm font-semibold text-forest">Cancel</a></div>
</form>
@endsection
