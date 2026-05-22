<?php

namespace App\Services;

use App\Models\LegalCase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DocumentVariableResolverService extends BaseService
{
    /**
     * Strict whitelist of fields that can be updated via the Quick Edit UX.
     */
    protected array $editableVariables = [
        'client.phone',
        'client.address',
        'client.email',
        'case.description',
    ];

    /**
     * Validation rules for editable fields.
     */
    protected array $validationRules = [
        'client.phone' => 'nullable|string|max:30',
        'client.address' => 'nullable|string|max:255',
        'client.email' => 'nullable|email|max:255',
        'case.description' => 'nullable|string|max:5000',
    ];

    /**
     * Map of legacy flat variables to modern nested property notation
     */
    protected array $legacyMap = [
        'client_name'      => 'client.name',
        'client_phone'     => 'client.phone',
        'client_email'     => 'client.email',
        'client_address'   => 'client.address',
        'case_title'       => 'case.title',
        'case_status'      => 'case.status',
        'case_description' => 'case.description',
        'started_at'       => 'case.started_at',
    ];

    /**
     * Extract dynamic variables from template content.
     */
    public function extractVariables(string $content): array
    {
        preg_match_all('/{{\s*(.*?)\s*}}/', $content, $matches);
        return array_unique($matches[1] ?? []);
    }

    /**
     * Dynamically map raw variables (including localized labels) back to dot notation.
     */
    protected function getMappedVariable(string $rawVar): string
    {
        // Direct map (legacy)
        if (isset($this->legacyMap[$rawVar])) {
            return $this->legacyMap[$rawVar];
        }

        // Reverse translate map (allows users to see translated labels in the editor)
        $locales = ['en', 'fr', 'ar'];
        $baseVars = [
            'client.name', 'client.email', 'client.phone', 'client.address',
            'case.title', 'case.status', 'case.description', 'case.started_at'
        ];
        
        foreach ($baseVars as $baseVar) {
            $parts = explode('.', $baseVar);
            $group = $parts[0] ?? '';
            $field = $parts[1] ?? '';
            
            foreach ($locales as $loc) {
                $translated = trans("document_variables.{$group}.{$field}", [], $loc);
                if ($rawVar === $translated) {
                    return str_replace('case.started_at', 'started_at', $baseVar); // ensure compatibility
                }
            }
        }

        return $rawVar; // Fallback to raw var
    }

    /**
     * Resolve variable statuses, friendly labels, and determine if they are missing.
     */
    public function resolveVariables(string $content, LegalCase $case): array
    {
        $foundVariables = $this->extractVariables($content);
        $statuses = [];

        $data = [
            'client' => $case->client ? $case->client->toArray() : [],
            'case'   => $case->toArray(),
            'tenant' => $case->tenant ? $case->tenant->toArray() : [],
            'court'  => $case->court ? $case->court->toArray() : [],
        ];

        // 🚀 Legal Engine Enhanced Data
        $data['court_name'] = $case->court?->name;
        $data['court_city'] = $case->court?->city;
        $data['court_type_ar'] = $case->court ? trans("courts.types.{$case->court->type}") : null;
        
        $plaintiffs = $case->parties->where('type', 'plaintiff');
        $defendants = $case->parties->where('type', 'defendant');
        
        $data['plaintiff_names'] = $plaintiffs->pluck('full_name')->implode(', ');
        $data['defendant_names'] = $defendants->pluck('full_name')->implode(', ');
        $data['plaintiff_count'] = $plaintiffs->count();
        $data['defendant_count'] = $defendants->count();
        
        $data['claims_list'] = $case->claims->pluck('content')->map(fn($c, $i) => ($i+1) . ". " . $c)->implode("\n");
        $data['claim_count'] = $case->claims->count();
        $data['total_claim_amount'] = $case->claims->sum('amount');

        $lawyerProfile = DB::table('lawyer_profiles')->where('tenant_id', $case->tenant_id)->first();
        if ($lawyerProfile) {
            $data['lawyer'] = (array) $lawyerProfile;
            $data['lawyer_full_name'] = $lawyerProfile->full_name;
            $data['lawyer_bar_number'] = $lawyerProfile->bar_number;
            $data['lawyer_office_address'] = $lawyerProfile->office_address;
        }
        
        // Metadata fields
        foreach ($case->fields as $field) {
            $data[$field->key] = $field->value;
        }

        // Format dates correctly if they exist in the array
        if (isset($data['case']['started_at'])) {
            $data['case']['started_at'] = $case->started_at ? $case->started_at->format('Y-m-d') : null;
        }

        foreach ($foundVariables as $rawVar) {
            $mappedVar = $this->getMappedVariable($rawVar);
            // Ensure compatibility with older legacy flat vars mapping
            $lookupVar = $this->legacyMap[$mappedVar] ?? $mappedVar;
            $value = data_get($data, $lookupVar);
            
            $isMissing = ($value === null || trim((string)$value) === '');
            
            // Generate friendly localized label
            $parts = explode('.', $mappedVar);
            $group = $parts[0] ?? '';
            $field = $parts[1] ?? '';
            
            $friendlyLabel = trans("document_variables.{$group}.{$field}");
            
            // Fallback if translation missing
            if ($friendlyLabel === "document_variables.{$group}.{$field}") {
                $friendlyLabel = ucwords(str_replace(['.', '_'], ' ', $rawVar));
            }

            $statuses[$rawVar] = [
                'key' => $rawVar,
                'label' => $friendlyLabel,
                'is_missing' => $isMissing,
                'value' => $value,
                'is_editable' => in_array($mappedVar, $this->editableVariables),
            ];
        }

        return $statuses;
    }

    /**
     * Update a specific variable directly from the Quick Edit UI securely.
     */
    public function updateVariable(string $rawVar, $value, LegalCase $case): void
    {
        $mappedVar = $this->getMappedVariable($rawVar);
        // Fallback for legacy items
        $mappedVar = $this->legacyMap[$mappedVar] ?? $mappedVar;

        if (!in_array($mappedVar, $this->editableVariables)) {
            throw ValidationException::withMessages([
                'variable' => "Unauthorized or unsupported variable update."
            ]);
        }
        
        $rules = [
            'value' => $this->validationRules[$mappedVar] ?? 'nullable|string'
        ];
        
        $validator = Validator::make(['value' => $value], $rules);
        
        if ($validator->fails()) {
            throw ValidationException::withMessages([
                $rawVar => $validator->errors()->first('value')
            ]);
        }

        $parts = explode('.', $mappedVar);
        $modelType = $parts[0];
        $field = $parts[1];

        DB::transaction(function () use ($modelType, $field, $value, $case, $mappedVar) {
            $oldValue = null;
            
            if ($modelType === 'client') {
                Gate::authorize('update', $case->client);
                $oldValue = $case->client->{$field};
                $case->client->update([$field => $value]);
            } elseif ($modelType === 'case') {
                Gate::authorize('update', $case);
                $oldValue = $case->{$field};
                $case->update([$field => $value]);
            }

            // Activity Logging
            if (method_exists($case, 'activities')) {
                $case->activities()->create([
                    'tenant_id' => $case->tenant_id,
                    'user_id'   => auth()->id(),
                    'action'    => "document_quick_edit",
                    'properties' => [
                        'message'   => "User updated {$mappedVar} from Document Generator",
                        'field'     => $mappedVar,
                        'old_value' => $oldValue,
                        'new_value' => $value,
                        'source'    => 'document_generator',
                    ],
                ]);
            }
        });
    }
}
