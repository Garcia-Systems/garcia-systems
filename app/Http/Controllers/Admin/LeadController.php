<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(Lead::statuses())],
            'source' => ['nullable', Rule::in(Lead::sources())],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $leads = Lead::query()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['source'] ?? null, fn ($query, $source) => $query->where('source', $source))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->latest('latest_activity_at')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'filters' => $filters,
            'statuses' => Lead::statuses(),
            'sources' => Lead::sources(),
        ]);
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', [
            'lead' => $lead->load(['contactSubmissions', 'assessments.responses.question']),
            'statuses' => Lead::statuses(),
        ]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Lead::statuses())],
            'notes' => ['nullable', 'string', 'max:5000'],
            'last_contacted_at' => ['nullable', 'date'],
            'next_follow_up_at' => ['nullable', 'date'],
        ]);

        $lead->update($data);

        return redirect()->route('admin.leads.show', $lead)->with('status', 'Lead updated.');
    }

    /**
     * Permanently deletes the lead with its contact messages and assessments
     * (the privacy policy promises this on request). There is no archive.
     */
    public function destroy(Lead $lead): RedirectResponse
    {
        DB::transaction(function () use ($lead) {
            $lead->contactSubmissions()->delete();
            $lead->assessments()->get()->each->delete(); // answers go with each assessment
            $lead->delete();
        });

        return redirect()->route('admin.leads.index')->with('status', 'Lead deleted, with its messages and assessments.');
    }
}
