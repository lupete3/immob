<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use Livewire\Component;
use Livewire\WithPagination;

class ContactMessagesManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = 'unread';
    public ?ContactMessage $selectedMessage = null;
    public bool $showDetailModal = false;

    public function mount(): void
    {
        if (!auth()->user()->isProprietaire() && !auth()->user()->isAssistant() && !auth()->user()->canManageFinances()) {
            abort(403, 'Accès messages non autorisé.');
        }
    }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'status'])) {
            $this->resetPage();
        }
    }

    public function viewMessage(int $id): void
    {
        $message = ContactMessage::where(function ($query) {
                $query->where('agency_id', auth()->user()->agency_id)->orWhereNull('agency_id');
            })
            ->with('plot')
            ->findOrFail($id);

        if (!$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        $this->selectedMessage = $message->fresh('plot');
        $this->showDetailModal = true;
    }

    public function markUnread(int $id): void
    {
        ContactMessage::where(function ($query) {
                $query->where('agency_id', auth()->user()->agency_id)->orWhereNull('agency_id');
            })
            ->whereKey($id)
            ->update(['read_at' => null]);
    }

    public function closeModals(): void
    {
        $this->showDetailModal = false;
        $this->selectedMessage = null;
    }

    public function render()
    {
        $messages = ContactMessage::where(function ($query) {
                $query->where('agency_id', auth()->user()->agency_id)->orWhereNull('agency_id');
            })
            ->with('plot')
            ->when($this->status === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->when($this->status === 'read', fn ($q) => $q->whereNotNull('read_at'))
            ->when($this->search, function ($q) {
                $q->where(function ($inner) {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('subject', 'like', '%' . $this->search . '%')
                        ->orWhere('plot_reference', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(15);

        $unreadCount = ContactMessage::where(function ($query) {
                $query->where('agency_id', auth()->user()->agency_id)->orWhereNull('agency_id');
            })
            ->whereNull('read_at')
            ->count();

        return view('livewire.admin.contact-messages-manager', compact('messages', 'unreadCount'));
    }
}
