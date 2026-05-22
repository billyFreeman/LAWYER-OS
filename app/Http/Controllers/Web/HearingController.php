<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Hearing;
use App\Models\LegalCase;
use App\Models\Court;
use App\Models\User;
use App\Services\Hearings\HearingService;
use App\Http\Requests\StoreHearingRequest;
use App\Http\Requests\UpdateHearingRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HearingController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected HearingService $service) {}

    public function index(string $locale, Request $request)
    {
        $this->authorize('viewAny', Hearing::class);

        $filters = $request->only(['case_id', 'status', 'hearing_type', 'assigned_to', 'from', 'to']);
        $hearings = $this->service->repository->filter($filters);

        return view('hearings.index', compact('hearings', 'filters'));
    }

    public function calendar(string $locale, Request $request)
    {
        $this->authorize('viewAny', Hearing::class);

        // For FullCalendar AJAX or initial load
        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->endOfMonth()->toDateString());

        $hearings = $this->service->repository->getForCalendar($start, $end);

        if ($request->ajax()) {
            return response()->json($hearings->map(fn($h) => [
                'id' => $h->id,
                'title' => ($h->title ?: $h->hearing_type->label()) . " - " . $h->legalCase->title,
                'start' => $h->hearing_date->toISOString(),
                'url' => route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $h->id]),
                'className' => $h->status->badgeClass(),
                'color' => $h->status == \App\Enums\HearingStatus::Completed ? '#10b981' : ($h->status == \App\Enums\HearingStatus::Postponed ? '#f59e0b' : '#1e293b'),
            ]));
        }

        return view('hearings.calendar', compact('hearings'));
    }

    public function show(string $locale, Hearing $hearing)
    {
        $this->authorize('view', $hearing);
        $hearing->load(['legalCase.client', 'assignedLawyer', 'court']);

        return view('hearings.show', compact('hearing'));
    }

    public function create(string $locale, Request $request)
    {
        $this->authorize('create', Hearing::class);

        $cases = LegalCase::select('id', 'title')->get();
        $courts = Court::all();
        $lawyers = User::whereIn('role', ['admin', 'lawyer'])->get();
        
        $selectedCaseId = $request->get('case_id');

        return view('hearings.create', compact('cases', 'courts', 'lawyers', 'selectedCaseId'));
    }

    public function store(string $locale, StoreHearingRequest $request)
    {
        $this->authorize('create', Hearing::class);

        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['created_by'] = auth()->id();

        $hearing = $this->service->create($data);

        return redirect()->route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing->id])
            ->with('success', __('hearings.messages.created'));
    }

    public function edit(string $locale, Hearing $hearing)
    {
        $this->authorize('update', $hearing);

        $cases = LegalCase::select('id', 'title')->get();
        $courts = Court::all();
        $lawyers = User::whereIn('role', ['admin', 'lawyer'])->get();

        return view('hearings.edit', compact('hearing', 'cases', 'courts', 'lawyers'));
    }

    public function update(string $locale, UpdateHearingRequest $request, Hearing $hearing)
    {
        $this->authorize('update', $hearing);

        $this->service->update($hearing, $request->validated());

        return redirect()->route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $hearing->id])
            ->with('success', __('hearings.messages.updated'));
    }

    public function destroy(string $locale, Hearing $hearing)
    {
        $this->authorize('delete', $hearing);

        $this->service->delete($hearing);

        return redirect()->route('hearings.index', ['locale' => app()->getLocale()])
            ->with('success', __('hearings.messages.deleted'));
    }

    public function complete(string $locale, Hearing $hearing, Request $request)
    {
        $this->authorize('update', $hearing);
        
        $data = $request->validate([
            'result' => 'required|string|max:2000',
            'judgment_summary' => 'nullable|string',
            'outcome_type' => 'nullable'
        ]);

        $this->service->markAsCompleted($hearing, $data);

        return back()->with('success', __('hearings.messages.completed'));
    }
}
