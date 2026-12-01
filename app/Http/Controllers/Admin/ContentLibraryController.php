<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FocusArea;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PostCategory;
use App\Models\ProjectCategory;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContentLibraryController extends Controller
{
    private const TYPES = [
        'pages' => ['label' => 'Pages', 'model' => Page::class, 'fields' => [
            'title' => ['Title', 'text', true], 'slug' => ['URL slug', 'slug', false], 'body' => ['Page content', 'textarea', false], 'is_published' => ['Published', 'checkbox', false],
        ]],
        'focus-areas' => ['label' => 'Focus areas', 'model' => FocusArea::class, 'fields' => [
            'title' => ['Title', 'text', true], 'slug' => ['URL slug', 'slug', false], 'introduction' => ['Introduction', 'textarea', false], 'challenges' => ['Challenges', 'textarea', false], 'interventions' => ['Interventions', 'textarea', false], 'outcomes' => ['Expected outcomes', 'textarea', false], 'image_url' => ['Image URL', 'url', false], 'sort_order' => ['Display order', 'number', false], 'is_published' => ['Published', 'checkbox', false],
        ]],
        'team' => ['label' => 'Team members', 'model' => TeamMember::class, 'fields' => [
            'name' => ['Name', 'text', true], 'role' => ['Role', 'text', true], 'biography' => ['Biography', 'textarea', false], 'image_url' => ['Portrait image URL', 'url', false], 'sort_order' => ['Display order', 'number', false], 'is_published' => ['Published', 'checkbox', false],
        ]],
        'partners' => ['label' => 'Partners', 'model' => Partner::class, 'fields' => [
            'name' => ['Organization name', 'text', true], 'website_url' => ['Website URL', 'url', false], 'logo_url' => ['Logo image URL', 'url', false], 'sort_order' => ['Display order', 'number', false], 'is_published' => ['Published', 'checkbox', false],
        ]],
        'testimonials' => ['label' => 'Testimonials', 'model' => Testimonial::class, 'fields' => [
            'person_name' => ['Person name', 'text', true], 'attribution' => ['Attribution', 'text', false], 'quote' => ['Approved quote', 'textarea', true], 'image_url' => ['Image URL', 'url', false], 'is_published' => ['Published', 'checkbox', false],
        ]],
        'project-categories' => ['label' => 'Project categories', 'model' => ProjectCategory::class, 'fields' => [
            'name' => ['Category name', 'text', true], 'slug' => ['URL slug', 'slug', false],
        ]],
        'post-categories' => ['label' => 'Story categories', 'model' => PostCategory::class, 'fields' => [
            'name' => ['Category name', 'text', true], 'slug' => ['URL slug', 'slug', false],
        ]],
    ];

    public function index(Request $request, string $type)
    {
        $definition = $this->definition($type);
        $model = $definition['model'];
        $records = $model::query()->when($request->filled('q'), function ($query) use ($request, $definition): void {
            $field = isset($definition['fields']['title']) ? 'title' : (isset($definition['fields']['name']) ? 'name' : 'person_name');
            $query->where($field, 'like', '%'.$request->string('q').'%');
        })->latest()->paginate(20)->withQueryString();
        return view('admin.content.index', compact('type', 'definition', 'records'));
    }

    public function create(string $type)
    {
        $definition = $this->definition($type);
        return view('admin.content.form', ['type' => $type, 'definition' => $definition, 'record' => new $definition['model'], 'seo' => null]);
    }

    public function store(Request $request, string $type)
    {
        $definition = $this->definition($type);
        $attributes = $this->validated($request, $type);
        $seo = $this->validatedSeo($request);
        $record = $definition['model']::create($attributes);
        $record->seoMetadata()->updateOrCreate([], $seo);
        $this->audit($request, $definition, $record, $type.'.created');
        return redirect()->route('admin.content.index', $type)->with('success', $definition['label'].' item created.');
    }

    public function edit(string $type, int $id)
    {
        $definition = $this->definition($type);
        $record = $definition['model']::findOrFail($id);
        return view('admin.content.form', ['type' => $type, 'definition' => $definition, 'record' => $record, 'seo' => method_exists($record, 'seoMetadata') ? $record->seoMetadata : null]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $definition = $this->definition($type);
        $record = $definition['model']::findOrFail($id);
        $record->update($this->validated($request, $type, $record));
        $seo = $this->validatedSeo($request);
        $record->seoMetadata()->updateOrCreate([], $seo);
        $this->audit($request, $definition, $record, $type.'.updated');
        return redirect()->route('admin.content.index', $type)->with('success', $definition['label'].' item updated.');
    }

    public function destroy(Request $request, string $type, int $id)
    {
        $definition = $this->definition($type);
        $record = $definition['model']::findOrFail($id);
        $this->audit($request, $definition, $record, $type.'.deleted');
        $record->delete();
        return redirect()->route('admin.content.index', $type)->with('success', $definition['label'].' item deleted.');
    }

    private function validated(Request $request, string $type, ?Model $record = null): array
    {
        $definition = $this->definition($type);
        $rules = [];
        foreach ($definition['fields'] as $key => [$label, $kind, $required]) {
            $rules[$key] = match ($kind) {
                'slug' => ['nullable', 'string', 'max:190', Rule::unique($record?->getTable() ?: (new $definition['model'])->getTable(), 'slug')->ignore($record?->getKey())],
                'url' => ['nullable', 'url', 'max:1000'], 'number' => ['nullable', 'integer', 'min:0', 'max:9999'],
                'checkbox' => ['nullable', 'boolean'], 'textarea' => [$required ? 'required' : 'nullable', 'string', 'max:40000'],
                default => [$required ? 'required' : 'nullable', 'string', 'max:'.($key === 'seo_description' ? '300' : '5000')],
            };
        }
        $data = $request->validate($rules);
        foreach ($definition['fields'] as $key => [$label, $kind]) if ($kind === 'checkbox') $data[$key] = $request->boolean($key);
        if (isset($definition['fields']['slug'])) {
            $base = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title'] ?? $data['name'] ?? $data['person_name'] ?? 'item');
            $slug = $base;
            $suffix = 2;
            while ($definition['model']::query()->where('slug', $slug)->when($record, fn ($query) => $query->where('id', '<>', $record->getKey()))->exists()) $slug = $base.'-'.($suffix++);
            $data['slug'] = $slug;
        }
        if (isset($definition['fields']['sort_order'])) $data['sort_order'] ??= 0;
        return $data;
    }

    private function validatedSeo(Request $request): array
    {
        $data = $request->validate([
            'seo_title' => ['nullable', 'string', 'max:190'], 'seo_description' => ['nullable', 'string', 'max:300'],
            'focus_keywords' => ['nullable', 'string', 'max:300'], 'canonical_url' => ['nullable', 'url', 'max:1000'],
            'og_image' => ['nullable', 'url', 'max:1000'], 'no_index' => ['nullable', 'boolean'],
        ]);
        $data['no_index'] = $request->boolean('no_index');
        return $data;
    }

    private function definition(string $type): array { abort_unless(isset(self::TYPES[$type]), 404); return self::TYPES[$type]; }

    private function audit(Request $request, array $definition, Model $record, string $action): void
    {
        AuditLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => $definition['model'], 'subject_id' => $record->getKey(), 'ip_address' => $request->ip()]);
    }
}
