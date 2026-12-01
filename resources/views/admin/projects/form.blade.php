@extends('layouts.admin')
@section('title', $project->exists ? 'Edit project' : 'New project')
@section('page_title', 'Projects')
@section('content')
<div class="mb-6"><a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-brand-orange-dark"> All projects</a><h1 class="mt-2 text-3xl text-forest">{{ $project->exists ? 'Edit project' : 'Create a project' }}</h1></div>
<form action="{{ $project->exists ? route('admin.projects.update',$project) : route('admin.projects.store') }}" method="post" enctype="multipart/form-data" class="max-w-5xl border border-forest/10 bg-white p-5 sm:p-8">
    @csrf @if($project->exists) @method('put') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div><label class="form-label" for="title">Project title *</label><input id="title" name="title" required value="{{ old('title',$project->title) }}" class="form-input"></div>
        <div><label class="form-label" for="slug">URL slug (optional)</label><input id="slug" name="slug" value="{{ old('slug',$project->slug) }}" class="form-input"></div>
        <div><label class="form-label" for="category">Category</label><select id="category" name="project_category_id" class="form-input"><option value="">Select later</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('project_category_id',$project->project_category_id)===$category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div><label class="form-label" for="focus">Focus area</label><select id="focus" name="focus_area_id" class="form-input"><option value="">Select later</option>@foreach($focusAreas as $focusArea)<option value="{{ $focusArea->id }}" @selected(old('focus_area_id',$project->focus_area_id)===$focusArea->id)>{{ $focusArea->title }}</option>@endforeach</select></div>
        <div><label class="form-label" for="location">Location</label><input id="location" name="location" value="{{ old('location',$project->location) }}" class="form-input"></div>
        <div><label class="form-label" for="status">Status *</label><select id="status" name="status" required class="form-input">@foreach(['draft','active','completed'] as $status)<option value="{{ $status }}" @selected(old('status',$project->status ?: 'draft')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
        <div><label class="form-label" for="starts">Start date</label><input id="starts" type="date" name="starts_on" value="{{ old('starts_on',$project->starts_on?->format('Y-m-d')) }}" class="form-input"></div>
        <div><label class="form-label" for="ends">End date</label><input id="ends" type="date" name="ends_on" value="{{ old('ends_on',$project->ends_on?->format('Y-m-d')) }}" class="form-input"></div>
        <div class="md:col-span-2"><label class="form-label" for="excerpt">Short description</label><textarea id="excerpt" name="excerpt" rows="3" class="form-input">{{ old('excerpt',$project->excerpt) }}</textarea></div>
        <div class="md:col-span-2"><label class="form-label" for="description">Full description</label><textarea id="description" name="description" rows="7" class="form-input">{{ old('description',$project->description) }}</textarea></div>
        @foreach(['objectives'=>'Objectives','activities'=>'Activities','beneficiaries'=>'Beneficiaries','outcomes'=>'Outcomes and impact'] as $field=>$label)<div><label class="form-label" for="{{ $field }}">{{ $label }}</label><textarea id="{{ $field }}" name="{{ $field }}" rows="4" class="form-input">{{ old($field,$project->$field) }}</textarea></div>@endforeach
        <div class="md:col-span-2"><label class="form-label" for="image">Featured image (JPG, PNG or WebP; max 5 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">@if($project->featured_image_url)<img src="{{ $project->featured_image_url }}" alt="Current project image" class="mt-3 h-32 w-48 object-cover">@endif</div>
        <div class="md:col-span-2"><label class="form-label" for="image_alt">Image description for accessibility</label><input id="image_alt" name="image_alt" value="{{ old('image_alt',$project->image_alt) }}" class="form-input"></div>
        <label class="flex items-center gap-3 text-sm text-forest"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$project->is_featured)) class="accent-forest">Feature this project on the homepage</label>
    </div>
    <fieldset class="mt-7 grid gap-5 border-t border-forest/10 pt-6 md:grid-cols-2">
        <legend class="form-label px-2">Search and social metadata</legend>
        <div><label for="seo_title" class="form-label">SEO title</label><input id="seo_title" name="seo_title" maxlength="190" value="{{ old('seo_title',$project->seoMetadata?->title) }}" class="form-input"></div>
        <div><label for="canonical_url" class="form-label">Canonical URL</label><input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url',$project->seoMetadata?->canonical_url) }}" class="form-input"></div>
        <div class="md:col-span-2"><label for="seo_description" class="form-label">Meta description</label><textarea id="seo_description" name="seo_description" maxlength="300" rows="2" class="form-input">{{ old('seo_description',$project->seoMetadata?->description) }}</textarea></div>
        <div><label for="focus_keywords" class="form-label">Focus keywords</label><input id="focus_keywords" name="focus_keywords" value="{{ old('focus_keywords',$project->seoMetadata?->focus_keywords) }}" class="form-input"></div>
        <div><label for="og_image" class="form-label">Open Graph image URL</label><input id="og_image" type="url" name="og_image" value="{{ old('og_image',$project->seoMetadata?->og_image) }}" class="form-input"></div>
        <label class="flex items-center gap-3 text-sm text-forest"><input type="checkbox" name="no_index" value="1" @checked(old('no_index',$project->seoMetadata?->no_index ?? false)) class="accent-forest">Hide this project from search engines</label>
    </fieldset>
    <div class="mt-7 flex flex-wrap gap-3 border-t border-forest/10 pt-6"><button class="inline-flex items-center gap-2 bg-forest px-6 py-3 text-sm font-bold text-white"><i data-lucide="save" class="h-4 w-4"></i>Save project</button><a href="{{ route('admin.projects.index') }}" class="border border-forest/15 px-6 py-3 text-sm font-semibold text-forest">Cancel</a></div>
</form>
@endsection
