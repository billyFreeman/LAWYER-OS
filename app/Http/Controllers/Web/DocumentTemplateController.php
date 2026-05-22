<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)
            ->with('templateCategory')
            ->where(function($q) {
                $q->where('tenant_id', tenant())
                  ->orWhereNull('tenant_id');
            });

        // 🔍 Filter by Search (Name)
        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // 📂 Filter by Category
        if ($categoryId = $request->get('category_id')) {
            $query->where('template_category_id', $categoryId);
        }

        // 🌐 Filter by Visibility
        if ($visibility = $request->get('visibility')) {
            if ($visibility === 'global') {
                $query->whereNull('tenant_id');
            } elseif ($visibility === 'firm') {
                $query->where('tenant_id', tenant());
            }
        }

        $templates = $query->latest()->paginate(15)->withQueryString();
        $categories = \App\Models\TemplateCategory::orderBy('sort_order')->get();

        return view('document-templates.index', compact('templates', 'categories'));
    }

    public function show($locale, DocumentTemplate $template)
    {
        // Security check
        if ($template->tenant_id !== null && $template->tenant_id !== tenant()) {
            abort(403);
        }

        return view('document-templates.show', compact('template'));
    }

    public function create()
    {
        $categories = \App\Models\TemplateCategory::orderBy('sort_order')->get();
        return view('document-templates.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'template_category_id' => 'required|exists:template_categories,id',
            'content'              => 'required|string',
        ]);

        $template = new DocumentTemplate($validated);
        $template->tenant_id = tenant();
        $template->version = 1;
        $template->save();

        app(\App\Services\LegalAuditService::class)->log('template_created', $template, null, $template->toArray());

        return redirect()->route('templates.index', ['locale' => app()->getLocale()])
            ->with('success', 'Template created successfully.');
    }

    public function edit($locale, DocumentTemplate $template)
    {
        // Security check
        if ($template->tenant_id !== null && $template->tenant_id !== tenant()) {
            abort(403);
        }

        $categories = \App\Models\TemplateCategory::orderBy('sort_order')->get();

        return view('document-templates.edit', compact('template', 'categories'));
    }

    public function update(Request $request, $locale, DocumentTemplate $template)
    {
        // Security check
        if ($template->tenant_id !== null && $template->tenant_id !== tenant()) {
            abort(403);
        }

        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'template_category_id' => 'required|exists:template_categories,id',
            'content'              => 'required|string',
        ]);

        $oldValues = $template->toArray();
        $template->update($validated);
        
        app(\App\Services\LegalAuditService::class)->log('template_edited', $template, $oldValues, $template->toArray());

        return redirect()->route('templates.index', ['locale' => app()->getLocale()])
            ->with('success', 'Template updated successfully (New Version: ' . $template->version . ').');
    }

    public function destroy($locale, DocumentTemplate $template)
    {
        // Security check
        if ($template->tenant_id !== tenant() && $template->tenant_id !== null) {
            abort(403);
        }

        if ($template->is_system) {
            return back()->with('error', 'System templates cannot be deleted.');
        }

        $oldValues = $template->toArray();
        $template->delete();
        
        app(\App\Services\LegalAuditService::class)->log('template_deleted', $template, $oldValues);

        return redirect()->route('templates.index', ['locale' => app()->getLocale()])
            ->with('success', 'Template deleted successfully.');
    }
}
