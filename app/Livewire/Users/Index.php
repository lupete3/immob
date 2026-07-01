<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function toggle(int $id): void
    {
        $user = User::where('agency_id', auth()->user()->agency_id)->findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
    }

    public function delete(int $id): void
    {
        $user = User::where('agency_id', auth()->user()->agency_id)->findOrFail($id);

        // Ne pas supprimer son propre compte
        if ($user->id === auth()->id()) {
            session()->flash('error', __('users.cannot_delete_self'));
            return;
        }

        $user->delete();
        session()->flash('success', __('users.deleted_success'));
    }

    public function render()
    {
        $users = User::where('agency_id', auth()->user()->agency_id)
            ->with('role')
            ->when(
                $this->search,
                fn($q) =>
                $q->where(function($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                })
            )
            ->paginate(15);

        return view('livewire.users.index', compact('users'));
    }
}
