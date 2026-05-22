<?php

namespace App\Livewire\Cases;

use App\Models\CaseParty;
use App\Models\Client;
use App\Models\LegalCase;
use Livewire\Component;
use Illuminate\Support\Str;

class PartiesManager extends Component
{
    public $caseId;
    public $showModal = false;
    public $editingPartyId = null;

    // Form fields
    public $type = 'defendant';
    public $full_name = '';
    public $identity_number = '';
    public $identity_type = 'cin';
    public $profession = '';
    public $address = '';
    public $phone = '';
    public $email = '';
    public $client_id = null;

    // Search
    public $searchClient = '';
    public $clientResults = [];

    protected $rules = [
        'type' => 'required|in:plaintiff,defendant,witness,representative',
        'full_name' => 'required|string|max:255',
        'identity_number' => 'nullable|string|max:50',
        'identity_type' => 'nullable|in:cin,passport,ice,rc,if,other',
        'profession' => 'nullable|string|max:255',
        'address' => 'nullable|string',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'client_id' => 'nullable|exists:clients,id',
    ];

    public function mount($caseId)
    {
        $this->caseId = $caseId;
    }

    public function updatedSearchClient($value)
    {
        if (strlen($value) < 2) {
            $this->clientResults = [];
            return;
        }

        $this->clientResults = Client::where('name', 'like', '%' . $value . '%')
            ->limit(5)
            ->get();
    }

    public function selectClient($clientId)
    {
        $client = Client::find($clientId);
        if ($client) {
            $this->client_id = $client->id;
            $this->full_name = $client->name;
            $this->phone = $client->phone;
            $this->email = $client->email;
            $this->address = $client->address;
            $this->searchClient = $client->name;
            $this->clientResults = [];
        }
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editParty($id)
    {
        $party = CaseParty::findOrFail($id);
        $this->editingPartyId = $party->id;
        $this->type = $party->type;
        $this->full_name = $party->full_name;
        $this->identity_number = $party->identity_number;
        $this->identity_type = $party->identity_type;
        $this->profession = $party->profession;
        $this->address = $party->address;
        $this->phone = $party->phone;
        $this->email = $party->email;
        $this->client_id = $party->client_id;
        
        if ($party->client_id) {
            $this->searchClient = $party->client->name;
        }

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'case_id' => $this->caseId,
            'tenant_id' => auth()->user()->tenant_id,
            'client_id' => $this->client_id,
            'type' => $this->type,
            'full_name' => $this->full_name,
            'identity_number' => $this->identity_number,
            'identity_type' => $this->identity_type,
            'profession' => $this->profession,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
        ];

        if ($this->editingPartyId) {
            CaseParty::findOrFail($this->editingPartyId)->update($data);
            session()->flash('success', __('cases.flash_updated'));
        } else {
            $data['uuid'] = (string) Str::uuid();
            CaseParty::create($data);
            session()->flash('success', __('cases.flash_created'));
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function deleteParty($id)
    {
        CaseParty::findOrFail($id)->delete();
        session()->flash('success', __('cases.flash_deleted'));
    }

    private function resetForm()
    {
        $this->editingPartyId = null;
        $this->type = 'defendant';
        $this->full_name = '';
        $this->identity_number = '';
        $this->identity_type = 'cin';
        $this->profession = '';
        $this->address = '';
        $this->phone = '';
        $this->email = '';
        $this->client_id = null;
        $this->searchClient = '';
        $this->clientResults = [];
    }

    public function render()
    {
        $parties = CaseParty::where('case_id', $this->caseId)
            ->get()
            ->groupBy('type');

        return view('livewire.cases.parties-manager', [
            'parties' => $parties
        ]);
    }
}
