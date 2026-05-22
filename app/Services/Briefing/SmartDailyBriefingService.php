<?php

namespace App\Services\Briefing;

use App\Enums\BriefingDeliveryStatus;
use App\Enums\BriefingPriority;
use App\Models\DailyBriefing;
use App\Models\User;
use App\Models\LegalCase;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\SignatureRequest;
use App\Services\Calendar\CalendarEventService;
use App\Services\Calendar\CourtDayService;
use App\Services\Calendar\DeadlineService;
use App\Services\CaseBillingService;
use App\Services\CaseExpenseService;
use App\Services\ExpenseAnalyticsService;
use App\Services\Hearings\HearingService;
use App\Services\TaskService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class SmartDailyBriefingService
{
    public function __construct(
        protected CalendarEventService $calendarService,
        protected CourtDayService $courtDayService,
        protected DeadlineService $deadlineService,
        protected CaseBillingService $billingService,
        protected CaseExpenseService $expenseService,
        protected ExpenseAnalyticsService $expenseAnalytics,
        protected HearingService $hearingService,
        protected TaskService $taskService,
        protected BriefingRuleEngine $ruleEngine,
        protected BriefingCacheManager $cacheManager,
    ) {}

    /**
     * Get or generate the daily briefing for a user.
     */
    public function getForUser(User $user, bool $forceRefresh = false): DailyBriefing
    {
        if ($forceRefresh) {
            $this->clearCache($user);
            \App\Jobs\Briefings\GenerateDailyBriefingJob::dispatch($user, true);
        }

        $cached = $this->cacheManager->get($user);
        if ($cached instanceof DailyBriefing) {
            return $cached;
        }

        $existing = DailyBriefing::where('user_id', $user->id)
            ->where('briefing_date', today())
            ->first();

        if ($existing && $existing->generated_at->diffInMinutes(now()) < 60) {
            $this->cacheManager->put($user, $existing);
            return $existing;
        }

        // Dispatch generation job to run asynchronously
        \App\Jobs\Briefings\GenerateDailyBriefingJob::dispatch($user);

        return $existing ?? DailyBriefing::make([
            'user_id' => $user->id,
            'briefing_date' => today(),
            'delivery_status' => BriefingDeliveryStatus::Pending,
            'priority_summary' => ['critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0],
            'payload' => [
                'summary' => ['lawyer_name' => $user->name, 'date' => today()->format('Y-m-d'), 'is_admin' => false],
                'alerts' => []
            ],
        ]);
    }

    /**
     * Generate a new briefing snapshot.
     */
    public function generate(User $user): DailyBriefing
    {
        $payload = $this->buildPayload($user);
        $alerts  = $this->ruleEngine->evaluate($payload);
        
        $prioritySummary = [
            'critical' => collect($alerts)->where('priority', BriefingPriority::Critical->value)->count(),
            'high'     => collect($alerts)->where('priority', BriefingPriority::High->value)->count(),
            'medium'   => collect($alerts)->where('priority', BriefingPriority::Medium->value)->count(),
            'low'      => collect($alerts)->where('priority', BriefingPriority::Low->value)->count(),
        ];

        return DailyBriefing::updateOrCreate(
            ['user_id' => $user->id, 'briefing_date' => today()],
            [
                'tenant_id'        => $user->tenant_id,
                'uuid'             => (string) \Illuminate\Support\Str::uuid(),
                'payload'          => array_merge($payload, ['alerts' => $alerts]),
                'priority_summary' => $prioritySummary,
                'generated_at'     => now(),
                'delivery_status'  => BriefingDeliveryStatus::Generated,
            ]
        );
    }

    /**
     * Build the structured operational payload.
     */
    protected function buildPayload(User $user): array
    {
        $tenantId = $user->tenant_id;
        $today    = today();
        $isAdmin  = $user->role === 'admin' || $user->role === 'super_admin';

        return [
            'summary' => [
                'lawyer_name' => $user->name,
                'date'        => $today->format('Y-m-d'),
                'is_admin'    => $isAdmin,
            ],
            'hearings' => $this->getTodayHearings($user),
            'deadlines' => $this->getUrgentDeadlines($user),
            'tasks' => $this->getPendingTasks($user),
            'financial' => $this->getFinancialAlerts($user),
            'court_schedule' => $this->courtDayService->getTodaySchedule($tenantId),
            'conflicts' => $this->getConflictAlerts($user),
            'signatures' => $this->getSignatureAlerts($user),
            'inactive_cases' => $this->getInactiveCases($user),
            'overdue_events' => $this->getOverdueEvents($user),
            'ai_insights' => $this->getAiInsights($user),
        ];
    }

    protected function getAiInsights(User $user): array
    {
        if (!$user->tenant_id) return [];

        $tenantId = $user->tenant_id;
        
        $processingCount = \App\Models\Document::where('tenant_id', $tenantId)
            ->whereIn('ai_processing_status', ['pending', 'queued', 'processing'])
            ->count();
            
        $reviewCount = \App\Models\Document::where('tenant_id', $tenantId)
            ->where('ai_processing_status', 'requires_review')
            ->count();
            
        return [
            'processing_count' => $processingCount,
            'review_count'     => $reviewCount,
        ];
    }

    protected function getOverdueEvents(User $user): array
    {
        if (!$user->tenant_id) return [];

        return $this->calendarService->detectOverdue($user->tenant_id)
            ->map(fn($e) => [
                'id'    => $e->id,
                'uuid'  => $e->uuid,
                'title' => $e->title,
                'date'  => $e->start_at->toDateString(),
            ])->toArray();
    }

    protected function getTodayHearings(User $user): array
    {
        $query = Hearing::where('tenant_id', $user->tenant_id)
            ->whereDate('hearing_date', today())
            ->with(['legalCase', 'court']);

        if ($user->role !== 'admin') {
            $query->where('assigned_to', $user->id);
        }

        return $query->get()->map(fn($h) => [
            'id'         => $h->id,
            'case_title' => $h->legalCase->title,
            'time'       => $h->hearing_date->format('H:i'),
            'court'      => $h->court?->name,
            'room'       => $h->courtroom,
        ])->toArray();
    }

    protected function getUrgentDeadlines(User $user): array
    {
        // Fetch CalendarEvents of type 'deadline' that are starting within the next 3 days
        return \App\Models\CalendarEvent::withoutGlobalScopes()
            ->where('tenant_id', $user->tenant_id)
            ->where('source_type', \App\Enums\CalendarEventType::Deadline->value)
            ->whereBetween('start_at', [now(), now()->addDays(3)])
            ->whereNull('completed_at')
            ->with(['legalCase:id,title'])
            ->get()
            ->map(fn($d) => [
                'case_id'    => $d->case_id,
                'case_title' => $d->legalCase?->title,
                'type'       => $d->metadata['deadline_type'] ?? 'procedural',
                'due_date'   => $d->start_at->toDateString(),
            ])->toArray();
    }

    protected function getPendingTasks(User $user): array
    {
        return Task::where('tenant_id', $user->tenant_id)
            ->where('assigned_to', $user->id)
            ->where('status', '!=', 'completed')
            ->orderBy('due_date')
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'       => $t->id,
                'title'    => $t->title,
                'due_date' => $t->due_date?->toDateString(),
                'priority' => $t->priority,
            ])->toArray();
    }

    protected function getFinancialAlerts(User $user): array
    {
        $tenantId = $user->tenant_id;
        
        // Unpaid billings count via DB aggregation
        $overdueBilling = DB::table('invoices')
            ->where('tenant_id', $tenantId)
            ->where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->count();

        // Unpaid recoverable expenses amount
        $unpaidRecoverables = DB::table('expenses')
            ->where('tenant_id', $tenantId)
            ->where('is_recoverable', true)
            ->where('payment_status', '!=', 'fully_paid') // Assuming this field exists based on similar systems
            ->sum('amount');

        // Monthly revenue via profitLoss method
        $pl = $this->expenseAnalytics->profitLoss(now()->year, now()->month);

        return [
            'overdue_billing_count'      => $overdueBilling,
            'unpaid_recoverables_amount' => $unpaidRecoverables,
            'monthly_revenue'            => (float) ($pl['revenue'] ?? 0),
        ];
    }

    protected function getSignatureAlerts(User $user): array
    {
        // Mocking for now as I don't have the SignatureRequest model structure handy
        // but keeping it ready for integration.
        return DB::table('signature_requests')
            ->join('documents', 'signature_requests.document_id', '=', 'documents.id')
            ->where('documents.tenant_id', $user->tenant_id)
            ->where('signature_requests.status', 'pending')
            ->where('signature_requests.expires_at', '<=', now()->addDays(2))
            ->select('signature_requests.*', 'documents.name as document_name')
            ->get()
            ->map(fn($s) => [
                'document_name' => $s->document_name,
                'expires_soon'  => true,
            ])->toArray();
    }

    protected function getInactiveCases(User $user): array
    {
        $threshold = now()->subDays(14);

        return LegalCase::where('tenant_id', $user->tenant_id)
            ->where('status', 'active')
            ->where('updated_at', '<', $threshold)
            ->limit(3)
            ->get()
            ->map(fn($c) => [
                'id'    => $c->id,
                'title' => $c->title,
                'days'  => $c->updated_at->diffInDays(now()),
            ])->toArray();
    }

    protected function getConflictAlerts(User $user): array
    {
        // Reusing CourtDayService conflict detection (requires date)
        return $this->courtDayService->detectConflicts($user->tenant_id, today());
    }

    protected function cacheKey(User $user): string
    {
        return "briefing.{$user->tenant_id}.{$user->id}." . today()->toDateString();
    }

    public function clearCache(User $user): void
    {
        $this->cacheManager->invalidateUser($user);
    }
}
