<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\GenerateDocumentRequest;
use App\Models\LegalCase;
use App\Services\DocumentGeneratorService;
use Illuminate\Http\JsonResponse;

class DocumentTemplateController extends BaseController
{
    protected DocumentGeneratorService $generatorService;

    public function __construct(DocumentGeneratorService $generatorService)
    {
        $this->generatorService = $generatorService;
    }

    /**
     * Generate a document for a specific case using a template.
     * 
     * POST /api/v1/cases/{case}/generate-document
     * 
     * @param GenerateDocumentRequest $request
     * @param LegalCase $case
     * @return JsonResponse
     */
    public function generate(GenerateDocumentRequest $request, LegalCase $case): JsonResponse
    {
        // 1. Authorize: Ensure user has access to the case
        // The policy handles tenant isolation and role permissions.
        $this->authorize('view', $case);

        try {
            // 2. Call DocumentGeneratorService
            $document = $this->generatorService->generate(
                $request->template_id,
                $case->id
            );

            // 3. Return Success with the generated document metadata
            return $this->successResponse(
                $document,
                'Document generated successfully from template',
                201
            );
        } catch (\Exception $e) {
            // Handle security or processing exceptions
            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 403
            );
        }
    }

    /**
     * Preview a document generation without saving the file.
     * 
     * POST /api/v1/cases/{case}/preview-document
     */
    public function preview(GenerateDocumentRequest $request, LegalCase $case): JsonResponse
    {
        $this->authorize('view', $case);

        try {
            $content = $this->generatorService->preview(
                $request->template_id,
                $case->id
            );

            return $this->successResponse(
                ['content' => $content],
                'Document preview generated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 403
            );
        }
    }
}
