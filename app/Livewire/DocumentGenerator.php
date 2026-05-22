<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DocumentTemplate;
use App\Models\LegalCase;

class DocumentGenerator extends Component
{
    public $step = 1;
    public $template_id = '';
    public $template_name = '';
    public $case_id = '';
    public $case_name = '';
    public $searchTemplate = '';
    public $searchCase = '';
    public $showExplorer = false;

    public $preview_content = '';
    public $available_variables = []; // Legacy array for backward compatibility if needed, but we'll use variable_statuses
    public $variable_statuses = [];
    public $quick_edit_data = [];
    public $document_history = [];
    public $ignored_variables = [];
    
    // Quick Edit Confirmation State
    public $confirming_var = null;
    public $confirming_value = null;

    public function setCase($id, $name)
    {
        $this->case_id = $id;
        $this->case_name = $name;
        $this->nextStep();
    }

    public function setTemplate($id, $name)
    {
        $this->template_id = $id;
        $this->template_name = $name;
        $this->nextStep();
    }

    public function loadPreview()
    {
        if ($this->template_id && $this->case_id) {
            try {
                $service = app(\App\Services\DocumentGeneratorService::class);
                $resolver = app(\App\Services\DocumentVariableResolverService::class);
                
                $this->preview_content = $service->preview($this->template_id, $this->case_id, $this->ignored_variables);
                
                $template = DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)->find($this->template_id);
                $case = LegalCase::with('client')->find($this->case_id);
                
                if ($template && $case) {
                    $this->variable_statuses = $resolver->resolveVariables($template->content, $case);
                    
                    // Filter out ignored variables from the status list if they are truly removed
                    // but we keep them so the user can "restore" them if needed.
                    
                    // Pre-fill quick edit data for missing variables
                    foreach ($this->variable_statuses as $var => $status) {
                        if ($status['is_missing'] && $status['is_editable'] && !in_array($var, $this->ignored_variables)) {
                            $this->quick_edit_data[$var] = '';
                        }
                    }
                }
            } catch (\Illuminate\Validation\ValidationException $e) {
                $this->preview_content = "<div class='p-8 text-center text-red-600 font-bold'>{$e->getMessage()}</div>";
            } catch (\Exception $e) {
                $this->preview_content = "<div class='p-8 text-center text-red-600 font-bold'>" . __('documents.preview_failed') . ": {$e->getMessage()}</div>";
            }
        }
    }

    public function confirmUpdate($var)
    {
        $this->confirming_var = $var;
        $this->confirming_value = $this->quick_edit_data[$var] ?? '';
    }

    public function cancelUpdate()
    {
        $this->confirming_var = null;
        $this->confirming_value = null;
    }

    public function saveMissingVariable()
    {
        if (!$this->confirming_var) {
            return;
        }

        try {
            $resolver = app(\App\Services\DocumentVariableResolverService::class);
            $case = LegalCase::with('client')->find($this->case_id);
            
            $resolver->updateVariable($this->confirming_var, $this->confirming_value, $case);
            
            // Reload preview and status list
            $this->loadPreview();
            
            // Close modal
            $this->cancelUpdate();
            
            session()->flash('success', "Information updated successfully");
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function toggleIgnoreVariable($var)
    {
        if (in_array($var, $this->ignored_variables)) {
            $this->ignored_variables = array_diff($this->ignored_variables, [$var]);
        } else {
            $this->ignored_variables[] = $var;
        }
        $this->loadPreview();
    }

    public function loadHistory()
    {
        if ($this->case_id) {
            $this->document_history = \App\Models\Document::with(['uploader', 'template'])
                ->where('case_id', $this->case_id)
                ->where('is_generated', true)
                ->latest()
                ->get();
        }
    }

    public function generate()
    {
        try {
            $service = app(\App\Services\DocumentGeneratorService::class);
            $service->generate($this->template_id, $this->case_id, $this->ignored_variables);
            
            $this->loadHistory();
            $this->step = 4;
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->addError('placeholders', $e->getMessage());
            session()->flash('error', $e->getMessage());
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function nextStep()
    {
        if ($this->step < 4) {
            $this->step++;
            
            if ($this->step === 3) {
                $this->loadPreview();
            }
        }
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public $ai_generation_id = null;
    public $ai_status = null;
    public $ai_error = null;
    public $ai_confidences = []; // store confidence levels for variables

    public function suggestMissingInformation()
    {
        // Duplicate Request Prevention
        if ($this->ai_status === 'pending' || $this->ai_status === 'processing') {
            session()->flash('error', "Please wait until the current AI generation finishes.");
            return;
        }

        $missingVars = [];
        foreach ($this->variable_statuses as $var => $status) {
            if ($status['is_missing'] && $status['is_editable']) {
                $missingVars[] = $var;
            }
        }

        if (empty($missingVars)) {
            session()->flash('error', "No editable missing variables to suggest.");
            return;
        }

        $template = DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)->find($this->template_id);
        
        try {
            $aiService = app(\App\Services\AI\AIService::class);
            $case = LegalCase::with('client')->find($this->case_id);
            
            $generation = $aiService->createGenerationRecord('autofill', [
                'case_id' => $case->id,
                'missing_variables' => $missingVars,
            ]);

            \App\Jobs\GenerateAutofillSuggestionsJob::dispatch(
                $generation->id,
                $case->toArray(),
                $case->client ? $case->client->toArray() : [],
                $missingVars,
                $template->content
            );

            $this->ai_generation_id = $generation->id;
            $this->ai_status = 'processing';
            $this->ai_error = null;
            $this->ai_confidences = [];
            
        } catch (\Exception $e) {
            session()->flash('error', "Failed to start AI: " . $e->getMessage());
        }
    }

    public function retryAIGeneration()
    {
        $this->ai_status = null;
        $this->ai_generation_id = null;
        $this->ai_error = null;
        $this->suggestMissingInformation();
    }

    public function pollAIGeneration()
    {
        if (!$this->ai_generation_id) return;

        $generation = \App\Models\AIGeneration::find($this->ai_generation_id);
        if (!$generation) return;

        $this->ai_status = $generation->status;

        if ($generation->status === 'completed') {
            $response = $generation->response;
            if (is_array($response)) {
                foreach ($response as $key => $data) {
                    // $data is now expected to be ['value' => '...', 'confidence' => 82]
                    $val = is_array($data) && isset($data['value']) ? $data['value'] : (is_scalar($data) ? $data : '');
                    $confidence = is_array($data) && isset($data['confidence']) ? $data['confidence'] : 0;

                    // Check if key exists in our quick edit data to prevent random fields
                    if (array_key_exists($key, $this->quick_edit_data)) {
                        $this->quick_edit_data[$key] = $val;
                        $this->ai_confidences[$key] = $confidence;
                    }
                }
            }
            $this->ai_generation_id = null; // stop polling
            session()->flash('success', "AI Suggestions loaded. Please review and save them.");
        } elseif ($generation->status === 'failed') {
            $this->ai_error = $generation->error_message ?? "AI generation failed. Please try again.";
            $this->ai_generation_id = null; // stop polling
        }
    }

    public function render()
    {
        $templates = DocumentTemplate::withoutGlobalScope(\App\Models\Scopes\TenantScope::class)
            ->where('name', 'like', '%' . $this->searchTemplate . '%')
            ->where(function($q) {
                $q->where('tenant_id', tenant())
                  ->orWhereNull('tenant_id');
            })
            ->latest()
            ->get();

        $cases = LegalCase::with('client')
            ->where('title', 'like', '%' . $this->searchCase . '%')
            ->orWhereHas('client', function($q) {
                $q->where('name', 'like', '%' . $this->searchCase . '%');
            })
            ->latest()
            ->get();

        return view('livewire.document-generator', [
            'templates' => $templates,
            'cases' => $cases,
            'isRtl' => app()->getLocale() == 'ar'
        ]);
    }
}
