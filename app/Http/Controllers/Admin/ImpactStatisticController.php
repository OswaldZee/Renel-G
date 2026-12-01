<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImpactStatistic;
use Illuminate\Http\Request;

class ImpactStatisticController extends Controller
{
    public function index() { return view('admin.impact.index', ['statistics' => ImpactStatistic::orderBy('sort_order')->paginate(20)]); }
    public function create() { return view('admin.impact.form', ['statistic' => new ImpactStatistic()]); }
    public function store(Request $request) { $statistic = ImpactStatistic::create($this->validated($request)); $this->audit('impact.created', $statistic->id); return redirect()->route('admin.impact-statistics.index')->with('success', 'Impact item saved.'); }
    public function edit(ImpactStatistic $impactStatistic) { return view('admin.impact.form', ['statistic' => $impactStatistic]); }
    public function update(Request $request, ImpactStatistic $impactStatistic) { $impactStatistic->update($this->validated($request)); $this->audit('impact.updated', $impactStatistic->id); return redirect()->route('admin.impact-statistics.index')->with('success', 'Impact item updated.'); }
    public function destroy(ImpactStatistic $impactStatistic) { $this->audit('impact.deleted', $impactStatistic->id); $impactStatistic->delete(); return redirect()->route('admin.impact-statistics.index')->with('success', 'Impact item deleted.'); }

    private function validated(Request $request): array
    {
        return $request->validate(['label' => ['required', 'string', 'max:190'], 'value' => ['nullable', 'string', 'max:80'], 'suffix' => ['nullable', 'string', 'max:40'], 'context' => ['nullable', 'string', 'max:190'], 'sort_order' => ['required', 'integer', 'min:0', 'max:999'], 'is_published' => ['nullable', 'boolean']]) + ['is_published' => $request->boolean('is_published')];
    }

    private function audit(string $action, int $id): void { \App\Models\AuditLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => ImpactStatistic::class, 'subject_id' => $id, 'ip_address' => request()->ip()]); }
}
