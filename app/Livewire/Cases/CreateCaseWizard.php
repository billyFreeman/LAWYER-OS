<?php

namespace App\Livewire\Cases;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Client;
use App\Models\Court;
use App\Models\LegalCase;
use App\Services\LegalCaseService;
use Illuminate\Support\Collection;

class CreateCaseWizard extends Component
{
    public $currentStep = 1;
    
    // Step 1: Basic Info
    public $title;
    public $reference;
    public $client_id;
    public $court_id;
    public $status = 'draft';
    public $priority = 'medium';
    public $description;
    public $use_client_as_plaintiff = true;

    // Step 2: Procedural Parties
    public $parties = [];

    // Step 3: Legal Claims
    public $claims = [];

    // Step 4: Legal Metadata
    public $facts;
    public $legal_basis;
    public $procedural_notes;
    public $court_chamber;
    public $execution_reference;

    // Search results
    public $clientSearch = '';
    public $isClientLocked = false;
    public ?LegalCase $case = null;

    protected $listeners = ['refreshWizard' => '$refresh'];

    public function mount(?LegalCase $case = null, \Illuminate\Http\Request $request)
    {
        if ($case && $case->exists) {
            $this->case = $case;
            $this->loadCaseData();
            $this->isClientLocked = true;
        } else {
            // Handle pre-selected client from URL (e.g. from client profile)
            if ($request->has('client_id')) {
                $client = Client::find($request->client_id);
                if ($client) {
                    $this->client_id = $client->id;
                    $this->clientSearch = $client->name;
                    $this->isClientLocked = true;
                }
            }

            // Initialize with one party and one claim
            $this->addParty();
            $this->addClaim();
        }
    }

    protected function loadCaseData()
    {
        $this->title = $this->case->title;
        $this->reference = $this->case->reference_number;
        $this->client_id = $this->case->client_id;
        $this->clientSearch = $this->case->client?->name;
        $this->court_id = $this->case->court_id;
        $this->status = $this->case->status;
        $this->priority = $this->case->priority;
        $this->description = $this->case->description;

        // Load Parties
        $this->parties = $this->case->parties->map(fn($p) => [
            'type' => $p->type,
            'full_name' => $p->full_name,
            'identity_type' => $p->identity_type,
            'identity_number' => $p->identity_number,
            'profession' => $p->profession,
            'address' => $p->address,
            'phone' => $p->phone,
            'email' => $p->email,
            'client_id' => $p->client_id,
        ])->toArray();
        if (empty($this->parties)) $this->addParty();

        // Load Claims
        $this->claims = $this->case->claims->map(fn($c) => [
            'category' => $c->category,
            'content' => $c->content,
        ])->toArray();
        if (empty($this->claims)) $this->addClaim();

        // Load Metadata
        $fields = $this->case->fields->pluck('value', 'key');
        $this->facts = $fields->get('facts');
        $this->legal_basis = $fields->get('legal_basis');
        $this->procedural_notes = $fields->get('procedural_notes');
        $this->court_chamber = $fields->get('court_chamber');
        $this->execution_reference = $fields->get('execution_reference');
    }

    public function addParty()
    {
        $this->parties[] = [
            'type' => 'plaintiff',
            'full_name' => '',
            'identity_type' => 'cin',
            'identity_number' => '',
            'profession' => '',
            'address' => '',
            'phone' => '',
            'email' => '',
            'client_id' => null
        ];
    }

    public function removeParty($index)
    {
        unset($this->parties[$index]);
        $this->parties = array_values($this->parties);
    }

    public function addClaim()
    {
        $this->claims[] = [
            'category' => 'financial',
            'content' => ''
        ];
    }

    public function removeClaim($index)
    {
        unset($this->claims[$index]);
        $this->claims = array_values($this->claims);
    }

    public function nextStep()
    {
        $this->validateCurrentStep();
        $this->currentStep++;
    }

    public function prevStep()
    {
        $this->currentStep--;
    }

    private function validateCurrentStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'title' => 'required|string|max:255',
                'client_id' => 'required|exists:clients,id',
                'court_id' => 'nullable|exists:courts,id',
                'status' => 'required',
                'priority' => 'required',
            ]);
            
            // If user wants to use client as plaintiff, auto-fill first party
            if ($this->use_client_as_plaintiff && !empty($this->parties)) {
                $client = Client::find($this->client_id);
                if ($client) {
                    $this->parties[0]['full_name'] = $client->name;
                    $this->parties[0]['identity_number'] = $client->cin ?? $client->rc;
                    $this->parties[0]['identity_type'] = $client->type === 'individual' ? 'cin' : 'rc';
                    $this->parties[0]['address'] = $client->address;
                    $this->parties[0]['phone'] = $client->phone;
                    $this->parties[0]['email'] = $client->email;
                    $this->parties[0]['client_id'] = $client->id;
                }
            }
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'parties.*.full_name' => 'required|string|max:255',
                'parties.*.type' => 'required|in:plaintiff,defendant,witness,representative',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'claims.*.content' => 'required|string',
            ]);
        }
    }

    public function save()
    {
        $this->validateCurrentStep();

        $service = app(LegalCaseService::class);

        $data = [
            'case' => [
                'client_id' => $this->client_id,
                'court_id' => $this->court_id,
                'title' => $this->title,
                'reference_number' => $this->reference,
                'description' => $this->description,
                'status' => $this->status,
                'priority' => $this->priority,
            ],
            'parties' => $this->parties,
            'claims' => $this->claims,
            'fields' => [
                'facts' => ['value' => $this->facts, 'type' => 'rich_text'],
                'legal_basis' => ['value' => $this->legal_basis, 'type' => 'rich_text'],
                'procedural_notes' => ['value' => $this->procedural_notes, 'type' => 'text'],
                'court_chamber' => ['value' => $this->court_chamber, 'type' => 'text'],
                'execution_reference' => ['value' => $this->execution_reference, 'type' => 'text'],
            ]
        ];

        if ($this->case) {
            $case = $service->updateCaseWithEngine($this->case, $data);
            $message = __('cases.flash_updated');
        } else {
            $case = $service->createCaseWithEngine($data);
            $message = __('cases.flash_created');
        }

        return redirect()->route('cases.show', [
            'locale' => app()->getLocale(),
            'case' => $case->id
        ])->with('success', $message);
    }

    public function getClientsProperty(): Collection
    {
        return Client::where('name', 'like', "%{$this->clientSearch}%")
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function courts()
    {
        return Court::withoutGlobalScopes()
            ->where(function($q) {
                $q->whereNull('tenant_id')
                  ->orWhere('tenant_id', tenant());
            })
            ->orderBy('city')
            ->orderBy('name')
            ->get();
    }

    public function selectClient($id, $name)
    {
        $this->client_id = $id;
        $this->clientSearch = $name;
    }

    public function render()
    {
        return view('livewire.cases.create-case-wizard');
    }
}
