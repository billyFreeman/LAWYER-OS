<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentTemplate;
use App\Models\LegalCase;
use Illuminate\Support\Facades\Config;
use App\Services\Upload\UploadService;
use App\Services\Storage\StorageResolverService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Mpdf\Mpdf;
use Mews\Purifier\Facades\Purifier;
use Illuminate\Support\Facades\Log;
use Exception;

class DocumentGeneratorService extends BaseService
{
    /**
     * Generate a professional PDF document from a template and store it.
     */
    public function generate(int $templateId, int $caseId, array $ignoredVariables = []): Document
    {
        try {
            // Increase resources for PDF processing
            set_time_limit(120);
            ini_set('memory_limit', '256M');

            // 1. Load and Validate Security
            Log::debug("Generating document for Template ID: {$templateId}, Case ID: {$caseId}");
            $template = $this->loadAndValidateTemplate($templateId);
            $case = $this->loadAndValidateCase($caseId);

            // 1b. Validate Taxonomy Requirements
            $this->validateTaxonomyRequirements($template, $case, $ignoredVariables);

            // 2. Render Template Content (HTML) with versioning
            $version = $template->currentVersion ?? $template->versions()->latest()->first();
            $templateContent = $version ? $version->content : $template->content;
            
            $renderedContent = $this->renderWithLogic($templateContent, $case);
            
            // Handle ignored variables
            foreach ($ignoredVariables as $var) {
                $pattern = '/{{\s*' . preg_quote($var, '/') . '\s*}}/';
                $renderedContent = preg_replace($pattern, '', $renderedContent);
            }
            
            // 3. Sanitize HTML for Security (Enterprise Grade)
            Log::debug("Rendering content logic finished. Sanitizing...");
            $sanitizedContent = Purifier::clean($renderedContent);

            // 4. Generate PDF with Metadata and Footer using mPDF (Superior Arabic Support)
            Log::debug("Starting mPDF generation...");
            $mpdf = new Mpdf([
                'mode'             => 'utf-8',
                'format'           => 'A4',
                'orientation'      => 'P',
                'margin_top'       => 10,
                'margin_bottom'    => 10,
                'margin_left'      => 10,
                'margin_right'     => 10,
                'autoArabic'       => true,
                'autoScriptToLang' => true,
                'autoLangToFont'   => true,
                'tempDir'          => storage_path('app/mpdf'),
                'fontDir'          => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
                    storage_path('fonts'),
                ]),
                'fontdata'         => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
                    'amiri' => [
                        'R' => 'Amiri-Regular.ttf',
                    ],
                    'cairo' => [
                        'R' => 'Cairo-Regular.ttf',
                    ],
                ],
            ]);

            $html = view('documents.pdf-template', [
                'title'       => $template->name,
                'content'     => $renderedContent,
                'client_name' => $case->client->name ?? 'N/A',
                'reference'   => "CASE-{$case->reference_number}",
                'locale'      => $template->language ?? app()->getLocale(),
                'metadata'    => [
                    'uuid' => (string) Str::uuid(),
                    'generated_at' => now()->toDateTimeString(),
                    'template_version' => $version ? $version->version : $template->version,
                    'tenant' => $case->tenant->name ?? 'N/A',
                ],
                'show_footer' => true,
                'signature_position' => $template->signature_position ?? 'split',
                'court_name' => $case->court->name ?? '',
            ])->render();

            Log::debug("HTML rendered. Writing to mPDF...");
            $mpdf->WriteHTML($html);
            Log::debug("mPDF WriteHTML finished. Getting output...");
            $pdfOutput = $mpdf->Output('', 'S');
            Log::debug("mPDF output received. Size: " . strlen($pdfOutput));

            // 5. Store using UploadService abstraction (tenant path normalization)
            $tenantId = $case->tenant_id;
            $uploadService = app(UploadService::class);
            $storagePath = $uploadService->storeRaw($pdfOutput, 'documents', 'pdf', $tenantId);
            $disk = app(StorageResolverService::class)->resolve('documents');


            // 7. Save Document metadata with Immutable Snapshotting
            $document = new Document([
                'uuid'              => (string) Str::uuid(),
                'case_id'           => $case->id,
                'name'              => $template->name,
                'original_name'     => $template->name . ".pdf",
                'file_path'         => $storagePath,
                'storage_path'      => $storagePath,
                'storage_disk'      => $disk,
                'storage_provider'  => app(StorageResolverService::class)->provider('documents'),
                'is_generated'      => true,
                'template_id'       => $template->id,
                'template_version_id' => $version ? $version->id : null,
                'template_version'  => $version ? $version->version : ($template->version ?? 1),
                'rendered_content'  => $renderedContent, // Final rendered snapshot
                'template_snapshot' => $templateContent,  // Original template snapshot
                'generated_hash'    => hash('sha256', $pdfOutput),
                'generation_metadata' => [
                    'user_id' => auth()->id(),
                    'ip' => request()->ip(),
                    'browser' => request()->userAgent(),
                    'variables_snapshot' => $this->getVariablesSnapshot($templateContent, $case)
                ],
                'disk'              => $disk,
                'mime_type'         => 'application/pdf',
                'size'              => strlen($pdfOutput),
            ]);

            $document->uploaded_by = auth()->id();
            $document->tenant_id   = $tenantId;
            $document->save();

            // 8. Log Enterprise Audit Trail
            app(LegalAuditService::class)->log('document_generated', $document, null, $document->toArray(), [
                'template_id' => $template->id,
                'case_id' => $case->id
            ]);

            return $document;

        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new Exception("Document generation failed: " . $e->getMessage());
        }
    }

    /**
     * Get a snapshot of all variables used in this generation.
     */
    protected function getVariablesSnapshot(string $content, LegalCase $case): array
    {
        $resolver = app(DocumentVariableResolverService::class);
        $statuses = $resolver->resolveVariables($content, $case);
        
        $snapshot = [];
        foreach ($statuses as $key => $status) {
            $snapshot[$key] = $status['value'];
        }
        return $snapshot;
    }

    /**
     * Core rendering engine with Dynamic Logic (Conditions) and Variable Parsing.
     */
    protected function renderWithLogic(string $content, LegalCase $case): string
    {
        $resolver = app(DocumentVariableResolverService::class);
        $statuses = $resolver->resolveVariables($content, $case);
        
        // 1. Evaluate Conditions (@if / @endif)
        $content = $this->evaluateConditions($content, $statuses);

        // 2. Replace Variables
        foreach ($statuses as $var => $status) {
            if ($status['is_missing']) {
                $missingLabel = trans('document_variables.missing_error', ['label' => $status['label']]);
                $value = "<span style='color:#DC2626; font-weight:bold;'>[{$missingLabel}]</span>";
            } else {
                $val = $status['value'];
                if (is_array($val) || is_object($val)) {
                    $val = json_encode($val);
                }
                $value = e($val);
            }

            $content = preg_replace('/{{\s*' . preg_quote($var, '/') . '\s*}}/', $value, $content);
        }

        return trim($content);
    }

    /**
     * Simple Sandbox-safe Condition Evaluator
     */
    protected function evaluateConditions(string $content, array $variables): string
    {
        // Pattern: @if(var) content @endif
        return preg_replace_callback('/@if\((.*?)\)(.*?)@endif/s', function($matches) use ($variables) {
            $varName = trim($matches[1]);
            $innerContent = $matches[2];
            
            $value = $variables[$varName]['value'] ?? null;
            
            // Truthy check
            $conditionMet = false;
            if (is_numeric($value)) {
                $conditionMet = $value > 0;
            } else {
                $conditionMet = !empty($value);
            }
            
            return $conditionMet ? $innerContent : '';
        }, $content);
    }

    /**
     * Validate that the case has all required information for the template category.
     */
    public function validateTaxonomyRequirements(DocumentTemplate $template, LegalCase $case, array $ignoredVariables = []): void
    {
        $category = $template->templateCategory;
        if (!$category || empty($category->required_placeholders)) {
            return;
        }

        $resolver = app(DocumentVariableResolverService::class);
        $statuses = $resolver->resolveVariables($template->content, $case);

        $missingItems = [];
        foreach ($category->required_placeholders as $placeholder) {
            $status = $statuses[$placeholder] ?? null;
            
            if ($status && $status['is_missing'] && !in_array($placeholder, $ignoredVariables)) {
                $missingItems[] = [
                    'label' => $status['label'],
                    'ar_label' => $status['label'], // Should be localized already
                ];
            }
        }

        if (!empty($missingItems)) {
            $missingLabels = array_column($missingItems, 'label');
            $message = app()->getLocale() === 'ar' 
                ? "عذراً، المعلومات التالية ناقصة لإنشاء هذا النوع من المستندات: " . implode('، ', $missingLabels)
                : "Missing required information: " . implode(', ', $missingLabels);

            throw ValidationException::withMessages([
                'placeholders' => [$message]
            ]);
        }
    }

    /**
     * Preview the rendered template content securely.
     */
    public function preview(int $templateId, int $caseId, array $ignoredVariables = []): string
    {
        $template = $this->loadAndValidateTemplate($templateId);
        $case = $this->loadAndValidateCase($caseId);

        $version = $template->currentVersion ?? $template->versions()->latest()->first();
        $templateContent = $version ? $version->content : $template->content;

        $renderedContent = $this->renderWithLogic($templateContent, $case);
        
        // Handle ignored variables
        foreach ($ignoredVariables as $var) {
            $pattern = '/{{\s*' . preg_quote($var, '/') . '\s*}}/';
            $renderedContent = preg_replace($pattern, '', $renderedContent);
        }

        return Purifier::clean($renderedContent);
    }

    /**
     * SECURITY: Load template and strictly validate tenant ownership.
     */
    protected function loadAndValidateTemplate(int $templateId): DocumentTemplate
    {
        $template = DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)
            ->with('currentVersion')
            ->findOrFail($templateId);

        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return $template;
        }

        if ($template->tenant_id !== null && $template->tenant_id !== tenant()) {
            abort(403, "Unauthorized: Template access denied.");
        }

        return $template;
    }

    /**
     * SECURITY: Load case and strictly validate tenant ownership.
     */
    protected function loadAndValidateCase(int $caseId): LegalCase
    {
        $case = LegalCase::with(['client', 'parties', 'claims', 'fields', 'court'])->findOrFail($caseId);

        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return $case;
        }

        if ($case->tenant_id !== tenant()) {
            abort(403, "Unauthorized: Case access denied.");
        }

        return $case;
    }

    /**
     * Log activity (kept for backward compatibility, redirects to LegalAuditService)
     */
    public function logActivity(Document $document, string $action): void
    {
        app(LegalAuditService::class)->log("document_{$action}", $document, null, null, [
            'document_name' => $document->name,
            'template_id' => $document->template_id
        ]);
    }
}
