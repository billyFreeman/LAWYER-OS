<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Document;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\Invoice;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $this->authorize('viewAny', Client::class);

        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $tenantId = auth()->user()->tenant_id;
        $results  = [];

        // 👥 Clients
        $clients = Client::where('tenant_id', $tenantId)
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('cin', 'LIKE', "%{$q}%")
                      ->orWhere('phone', 'LIKE', "%{$q}%")
                      ->orWhere('email', 'LIKE', "%{$q}%");
            })
            ->limit(4)
            ->get(['id', 'name', 'cin', 'type']);

        foreach ($clients as $c) {
            $results[] = [
                'group'    => 'clients',
                'icon'     => 'person',
                'label'    => $c->name,
                'sublabel' => $c->cin ?? $c->type,
                'url'      => route('clients.show', ['locale' => app()->getLocale(), 'client' => $c->id]),
                'color'    => 'emerald',
            ];
        }

        // 📁 Cases
        $cases = LegalCase::where('tenant_id', $tenantId)
            ->where(function ($query) use ($q) {
                $query->where('title', 'LIKE', "%{$q}%")
                      ->orWhere('reference_number', 'LIKE', "%{$q}%")
                      ->orWhere('description', 'LIKE', "%{$q}%");
            })
            ->with('client:id,name')
            ->limit(4)
            ->get(['id', 'title', 'reference_number', 'status', 'client_id']);

        foreach ($cases as $c) {
            $results[] = [
                'group'    => 'cases',
                'icon'     => 'folder_special',
                'label'    => $c->title,
                'sublabel' => ($c->reference_number ?? '') . ($c->client ? ' — ' . $c->client->name : ''),
                'url'      => route('cases.show', ['locale' => app()->getLocale(), 'case' => $c->id]),
                'color'    => 'blue',
            ];
        }

        // 📄 Documents (name + OCR text)
        $docs = Document::where('tenant_id', $tenantId)
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('ai_summary', 'LIKE', "%{$q}%")
                      ->orWhereRaw("JSON_EXTRACT(generation_metadata, '$.ocr_text') LIKE ?", ["%{$q}%"]);
            })
            ->limit(3)
            ->get(['id', 'name', 'mime_type', 'created_at']);

        foreach ($docs as $d) {
            $results[] = [
                'group'    => 'documents',
                'icon'     => 'description',
                'label'    => $d->name,
                'sublabel' => $d->mime_type . ' — ' . $d->created_at->format('Y-m-d'),
                'url'      => route('documents.show', ['locale' => app()->getLocale(), 'document' => $d->id]),
                'color'    => 'indigo',
            ];
        }

        // 📅 Hearings
        $hearings = Hearing::where('tenant_id', $tenantId)
            ->where(function ($query) use ($q) {
                $query->where('title', 'LIKE', "%{$q}%")
                      ->orWhere('location', 'LIKE', "%{$q}%");
            })
            ->with('case:id,title')
            ->limit(3)
            ->get(['id', 'title', 'hearing_date', 'case_id']);

        foreach ($hearings as $h) {
            $results[] = [
                'group'    => 'hearings',
                'icon'     => 'gavel',
                'label'    => $h->title ?? 'جلسة',
                'sublabel' => ($h->hearing_date?->format('Y-m-d') ?? '') . ($h->case ? ' — ' . $h->case->title : ''),
                'url'      => route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $h->id]),
                'color'    => 'amber',
            ];
        }

        // ✅ Tasks
        $tasks = Task::where('tenant_id', $tenantId)
            ->where('title', 'LIKE', "%{$q}%")
            ->limit(3)
            ->get(['id', 'title', 'status', 'due_date']);

        foreach ($tasks as $t) {
            $results[] = [
                'group'    => 'tasks',
                'icon'     => 'assignment',
                'label'    => $t->title,
                'sublabel' => $t->status . ($t->due_date ? ' — أجل: ' . $t->due_date->format('Y-m-d') : ''),
                'url'      => route('tasks.show', ['locale' => app()->getLocale(), 'task' => $t->id]),
                'color'    => 'rose',
            ];
        }

        return response()->json([
            'results' => $results,
            'count'   => count($results),
            'query'   => $q,
        ]);
    }
}
