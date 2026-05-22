<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\Client;
use App\Services\CRM\ClientSimilarityService;
use Livewire\Component;

class CreateClientFromJudgment extends Component
{
    public Document $document;
    public string $plaintiffName = '';
    public string $cin = '';
    public string $phone = '';
    public string $address = '';
    
    public string $linkMode = 'create'; // 'create' or 'link'
    public ?int $selectedClientId = null;
    public array $duplicates = [];

    public function mount(Document $document)
    {
        $this->document = $document;
        $meta = $document->generation_metadata ?? [];
        $suggestions = $meta['extracted_suggestions'] ?? [];

        // Prefill from AI extraction
        $this->plaintiffName = $suggestions['plaintiff_name'] ?? $suggestions['parties'][0] ?? '';
        $this->cin = $suggestions['cin'] ?? '';
        $this->phone = $suggestions['phone'] ?? '';
        $this->address = $suggestions['address'] ?? '';

        // Run similarity service to detect duplicates
        $this->checkDuplicates();
    }

    public function checkDuplicates()
    {
        $similarityService = app(ClientSimilarityService::class);
        $this->duplicates = $similarityService->findDuplicates([
            'plaintiff_name' => $this->plaintiffName,
            'cin' => $this->cin,
            'phone' => $this->phone,
            'address' => $this->address,
        ]);

        if (!empty($this->duplicates)) {
            $this->linkMode = 'link';
            $this->selectedClientId = $this->duplicates[0]['client']['id'];
        }
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['plaintiffName', 'cin', 'phone', 'address'])) {
            $this->checkDuplicates();
        }
    }

    public function save()
    {
        $this->validate([
            'plaintiffName' => 'required|string|max:255',
            'cin' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
        ]);

        if ($this->linkMode === 'link') {
            if (!$this->selectedClientId) {
                session()->flash('error', __('يرجى تحديد عميل للربط معه.'));
                return;
            }
            $client = Client::findOrFail($this->selectedClientId);
        } else {
            // Create a brand new client
            $client = new Client();
            $client->tenant_id = auth()->user()->tenant_id;
            $client->user_id = auth()->id();
            $client->name = $this->plaintiffName;
            $client->cin = $this->cin;
            $client->phone = $this->phone;
            $client->address = $this->address;
            $client->type = \App\Enums\ClientType::INDIVIDUAL;
            $client->status = 'active';
            $client->save();
        }

        // Link client to document metadata
        $meta = $this->document->generation_metadata ?? [];
        $meta['resolved_client_id'] = $client->id;
        $this->document->generation_metadata = $meta;
        $this->document->save();

        session()->flash('success', __('تم ربط العميل بنجاح!'));
        $this->dispatch('clientResolved', $client->id);
    }

    public function render()
    {
        return view('livewire.create-client-from-judgment');
    }
}
