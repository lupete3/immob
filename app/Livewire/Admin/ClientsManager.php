<?php

namespace App\Livewire\Admin;

use App\Models\Client;
use Livewire\Component;
use Livewire\WithPagination;

class ClientsManager extends Component
{
    use WithPagination;

    // Champs du formulaire
    public ?Client $editingClient = null;
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';

    // Recherche
    public string $search = '';

    // Fiche client détaillée
    public ?Client $selectedClient = null;

    // Modales
    public bool $showFormModal = false;
    public bool $showDetailModal = false;
    public bool $showDeleteModal = false;
    public ?int $clientIdToDelete = null;

    protected array $rules = [
        'name' => 'required|string|min:3|max:100',
        'phone' => 'required|string|max:20',
        'email' => 'nullable|email|max:100',
        'address' => 'nullable|string|max:200',
    ];

    public function updating($name)
    {
        if ($name === 'search') {
            $this->resetPage();
        }
    }

    public function createClient()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function editClient(int $id)
    {
        $this->resetForm();
        $client = Client::where('agency_id', auth()->user()->agency_id)->findOrFail($id);
        $this->editingClient = $client;
        
        $this->name = $client->name;
        $this->phone = $client->phone;
        $this->email = $client->email ?? '';
        $this->address = $client->address ?? '';

        $this->showFormModal = true;
    }

    public function viewDetail(int $id)
    {
        // Charger le client avec toutes ses ventes, parcelles et paiements (pour éviter le N+1)
        $this->selectedClient = Client::where('agency_id', auth()->user()->agency_id)
            ->with(['sales.plot', 'sales.payments', 'sales.instalments'])
            ->findOrFail($id);
        
        $this->showDetailModal = true;
    }

    public function saveClient()
    {
        $this->validate();

        $data = [
            'agency_id' => auth()->user()->agency_id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email ?: null,
            'address' => $this->address ?: null,
        ];

        if ($this->editingClient) {
            $this->editingClient->update($data);
            session()->flash('success', 'Le client a été mis à jour avec succès.');
        } else {
            Client::create($data);
            session()->flash('success', 'Le client a été créé avec succès.');
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmDelete(int $id)
    {
        // Seul le propriétaire peut supprimer
        if (!auth()->user()->isProprietaire()) {
            session()->flash('error', 'Action non autorisée. Seul le propriétaire peut supprimer un client.');
            return;
        }

        $client = Client::where('agency_id', auth()->user()->agency_id)->findOrFail($id);

        // Vérifier si le client a des achats actifs
        if ($client->sales()->where('status', '!=', 'annulee')->exists()) {
            session()->flash('error', 'Impossible de supprimer ce client car il possède des achats immobiliers actifs.');
            return;
        }

        $this->clientIdToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteClient()
    {
        if ($this->clientIdToDelete) {
            $client = Client::where('agency_id', auth()->user()->agency_id)->findOrFail($this->clientIdToDelete);
            $client->delete();
            session()->flash('success', 'Le client a été supprimé avec succès.');
        }

        $this->showDeleteModal = false;
        $this->clientIdToDelete = null;
    }

    public function closeModals()
    {
        $this->showFormModal = false;
        $this->showDetailModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['editingClient', 'name', 'phone', 'email', 'address', 'clientIdToDelete', 'selectedClient']);
        $this->resetValidation();
    }

    public function render()
    {
        $clients = Client::where('agency_id', auth()->user()->agency_id)
            ->when($this->search, function($q) {
                $q->where(function($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.clients-manager', compact('clients'));
    }
}
