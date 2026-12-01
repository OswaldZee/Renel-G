<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $stories = Post::with('category')->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))->latest()->paginate(15)->withQueryString();
        return view('admin.stories.index', compact('stories'));
    }

    public function create() { return view('admin.stories.form', ['story' => new Post(), 'categories' => PostCategory::orderBy('name')->get()]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $story = Post::create($this->attributes($request, $data));
        $story->seoMetadata()->updateOrCreate([], $this->seoAttributes($data));
        $this->audit('story.created', $story->id);
        return redirect()->route('admin.stories.index')->with('success', 'Story saved.');
    }

    public function edit(Post $story) { return view('admin.stories.form', ['story' => $story, 'categories' => PostCategory::orderBy('name')->get()]); }

    public function update(Request $request, Post $story)
    {
        $data = $this->validated($request, $story);
        $story->update($this->attributes($request, $data, $story));
        $story->seoMetadata()->updateOrCreate([], $this->seoAttributes($data));
        $this->audit('story.updated', $story->id);
        return redirect()->route('admin.stories.index')->with('success', 'Story updated.');
    }

    public function destroy(Post $story)
    {
        $this->audit('story.deleted', $story->id);
        $story->delete();
        return redirect()->route('admin.stories.index')->with('success', 'Story deleted.');
    }

    private function validated(Request $request, ?Post $story = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:190'], 'slug' => ['nullable', 'string', 'max:190', Rule::unique('posts', 'slug')->ignore($story?->id)],
            'post_category_id' => ['nullable', 'exists:post_categories,id'], 'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:60000'], 'seo_title' => ['nullable', 'string', 'max:190'], 'seo_description' => ['nullable', 'string', 'max:300'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'image_alt' => ['nullable', 'string', 'max:190'], 'is_published' => ['nullable', 'boolean'],
            'focus_keywords' => ['nullable', 'string', 'max:300'], 'canonical_url' => ['nullable', 'url', 'max:1000'], 'og_image' => ['nullable', 'url', 'max:1000'], 'no_index' => ['nullable', 'boolean'],
        ]);
    }

    private function attributes(Request $request, array $data, ?Post $story = null): array
    {
        $attributes = collect($data)->except(['image', 'focus_keywords', 'canonical_url', 'og_image', 'no_index'])->all();
        $attributes['body'] = HtmlSanitizer::clean($attributes['body'] ?? null);
        $attributes['slug'] = $data['slug'] ?: $this->uniqueSlug($data['title'], $story?->id);
        $attributes['user_id'] = auth()->id();
        $attributes['is_published'] = (bool) ($data['is_published'] ?? false);
        $attributes['published_at'] = $attributes['is_published'] ? ($story?->published_at ?: now()) : null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('stories', 'public');
            $attributes['featured_image_url'] = Storage::url($path);
            if ($story?->featured_image_url && str_starts_with($story->featured_image_url, '/storage/')) Storage::disk('public')->delete(substr($story->featured_image_url, 9));
        }
        return $attributes;
    }

    private function seoAttributes(array $data): array
    {
        return ['title' => $data['seo_title'] ?? null, 'description' => $data['seo_description'] ?? null, 'focus_keywords' => $data['focus_keywords'] ?? null, 'canonical_url' => $data['canonical_url'] ?? null, 'og_image' => $data['og_image'] ?? null, 'no_index' => (bool) ($data['no_index'] ?? false)];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'story';
        $slug = $base;
        $suffix = 2;
        while (DB::table('posts')->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }

    private function audit(string $action, int $id): void
    {
        \App\Models\AuditLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => Post::class, 'subject_id' => $id, 'ip_address' => request()->ip()]);
    }
}
