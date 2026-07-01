<?php

namespace App\Livewire\Admin;

use App\Models\Agency;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('agencies.title')]
class Agencies extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showingModal = false;
    public bool $isEditing = false;

    // Form fields
    public ?int $agencyId = null;
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $subscription_status = 'active';
    public $subscription_ends_at;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showingModal = true;
    }

    public function edit(Agency $agency): void
    {
        $this->resetForm();
        $this->agencyId = $agency->id;
        $this->name = $agency->name;
        $this->phone = $agency->phone ?? '';
        $this->email = $agency->email ?? '';
        $this->address = $agency->address ?? '';
        $this->subscription_status = $agency->subscription_status;
        $this->subscription_ends_at = $agency->subscription_ends_at?->format('Y-m-d');

        $this->isEditing = true;
        $this->showingModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'subscription_status' => 'required|in:active,inactive,expired,trial',
            'subscription_ends_at' => 'nullable|date',
        ]);

        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'subscription_status' => $this->subscription_status,
            'subscription_ends_at' => $this->subscription_ends_at ?: null,
        ];

        if ($this->isEditing && $this->agencyId) {
            Agency::find($this->agencyId)->update($data);
            session()->flash('success', __('agencies.updated_success'));
        } else {
            Agency::create($data);
            session()->flash('success', __('agencies.saved_success'));
        }

        $this->showingModal = false;
        $this->resetForm();
    }

    public function delete(Agency $agency): void
    {
        $agency->delete();
        session()->flash('success', __('agencies.deleted_success'));
    }

    public function toggleStatus(Agency $agency): void
    {
        $newStatus = $agency->subscription_status === 'active' ? 'inactive' : 'active';
        $agency->update(['subscription_status' => $newStatus]);
        session()->flash('success', __('agencies.status_updated'));
    }

    private function resetForm(): void
    {
        $this->agencyId = null;
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->address = '';
        $this->subscription_status = 'active';
        $this->subscription_ends_at = null;
    }

    public function render()
    {
        $agencies = Agency::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%'))
            ->latest()
            ->paginate(12);

        return view('livewire.admin.agencies', [
            'agencies' => $agencies,
        ]);
    }
}
