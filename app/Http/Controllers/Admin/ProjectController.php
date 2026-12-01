<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FocusArea;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('category')->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))->latest()->paginate(15)->withQueryString();
        return view('admin.projects.index', compact('projects'));
    }

    public function create() { return view('admin.projects.form', ['project' => new Project(), 'categories' => ProjectCategory::orderBy('name')->get(), 'focusAreas' => FocusArea::orderBy('title')->get()]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $project = Project::create($this->attributes($request, $data));
        $project->seoMetadata()->updateOrCreate([], $this->seoAttributes($data));
        $this->audit('project.created', $project->id);
        return redirect()->route('admin.projects.index')->with('success', 'Project saved.');
    }

    public function edit(Project $project) { return view('admin.projects.form', ['project' => $project, 'categories' => ProjectCategory::orderBy('name')->get(), 'focusAreas' => FocusArea::orderBy('title')->get()]); }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request, $project);
        $project->update($this->attributes($request, $data, $project));
        $project->seoMetadata()->updateOrCreate([], $this->seoAttributes($data));
        $this->audit('project.updated', $project->id);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $this->audit('project.deleted', $project->id);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'project_category_id' => ['nullable', 'exists:project_categories,id'], 'focus_area_id' => ['nullable', 'exists:focus_areas,id'],
            'excerpt' => ['nullable', 'string', 'max:500'], 'description' => ['nullable', 'string', 'max:40000'],
            'location' => ['nullable', 'string', 'max:190'], 'starts_on' => ['nullable', 'date'], 'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'status' => ['required', Rule::in(['draft', 'active', 'completed'])], 'objectives' => ['nullable', 'string', 'max:12000'],
            'activities' => ['nullable', 'string', 'max:12000'], 'beneficiaries' => ['nullable', 'string', 'max:12000'], 'outcomes' => ['nullable', 'string', 'max:12000'],
            'is_featured' => ['nullable', 'boolean'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:190'],
            'seo_title' => ['nullable', 'string', 'max:190'], 'seo_description' => ['nullable', 'string', 'max:300'],
            'focus_keywords' => ['nullable', 'string', 'max:300'], 'canonical_url' => ['nullable', 'url', 'max:1000'],
            'og_image' => ['nullable', 'url', 'max:1000'], 'no_index' => ['nullable', 'boolean'],
        ]);
    }

    private function attributes(Request $request, array $data, ?Project $project = null): array
    {
        $slug = $data['slug'] ?: $this->uniqueSlug($data['title'], $project?->id);
        $attributes = collect($data)->except(['image', 'is_featured', 'seo_title', 'seo_description', 'focus_keywords', 'canonical_url', 'og_image', 'no_index'])->all();
        $attributes['slug'] = $slug;
        $attributes['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $attributes['published_at'] = $data['status'] === 'draft' ? null : ($project?->published_at ?: now());
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $attributes['featured_image_url'] = Storage::url($path);
            if ($project?->featured_image_url && str_starts_with($project->featured_image_url, '/storage/')) Storage::disk('public')->delete(substr($project->featured_image_url, 9));
        }
        return $attributes;
    }

    private function seoAttributes(array $data): array
    {
        return ['title' => $data['seo_title'] ?? null, 'description' => $data['seo_description'] ?? null, 'focus_keywords' => $data['focus_keywords'] ?? null, 'canonical_url' => $data['canonical_url'] ?? null, 'og_image' => $data['og_image'] ?? null, 'no_index' => (bool) ($data['no_index'] ?? false)];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $suffix = 2;
        while (DB::table('projects')->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }

    private function audit(string $action, int $id): void
    {
        \App\Models\AuditLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => Project::class, 'subject_id' => $id, 'ip_address' => request()->ip()]);
    }
}
