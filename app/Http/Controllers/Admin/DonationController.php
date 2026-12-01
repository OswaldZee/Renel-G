<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $this->validateFilters($request);
        $donations = $this->query($request)->with(['donor', 'project', 'transactions'])->latest()->paginate(25)->withQueryString();
        $projects = Project::orderBy('title')->get(['id', 'title']);
        return view('admin.donations.index', compact('donations', 'projects'));
    }

    public function export(Request $request)
    {
        $this->validateFilters($request);
        $fileName = 'renel-donations-'.now()->format('Y-m-d').'.csv';
        return response()->streamDownload(function () use ($request): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Reference', 'Date', 'Status', 'Amount', 'Currency', 'Frequency', 'Purpose', 'Project', 'Donor', 'Email', 'Anonymous']);
            $this->query($request)->with(['donor', 'project'])->orderBy('id')->chunk(500, function ($donations) use ($output): void {
                foreach ($donations as $donation) {
                    $values = [$donation->reference, $donation->created_at?->toIso8601String(), $donation->status, $donation->amount, $donation->currency, $donation->frequency, $donation->purpose, $donation->project?->title, $donation->is_anonymous ? 'Anonymous' : $donation->donor?->name, $donation->is_anonymous ? '' : $donation->donor?->email, $donation->is_anonymous ? 'Yes' : 'No'];
                    fputcsv($output, array_map(fn ($value) => is_string($value) && preg_match('/^[=+\-@]/', $value) ? "'".$value : $value, $values));
                }
            });
            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(Request $request)
    {
        return Donation::query()->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('project'), fn ($query) => $query->where('project_id', $request->integer('project')))
            ->when($request->filled('donor'), fn ($query) => $query->whereHas('donor', fn ($donor) => $donor->where('email', 'like', '%'.$request->string('donor').'%')->orWhere('name', 'like', '%'.$request->string('donor').'%')));
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'status' => ['nullable', 'in:pending,successful,failed,cancelled'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'project' => ['nullable', 'integer', 'exists:projects,id'],
            'donor' => ['nullable', 'string', 'max:190'],
        ]);
    }
}
