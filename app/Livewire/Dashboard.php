<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\User;
use App\Models\Plot;
use App\Models\Client;
use App\Models\Sale;
use App\Models\FinancialTransaction;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function mount()
    {
        if (auth()->user()->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }
    }

    public function render()
    {
        $user = auth()->user();
        $agency = $user->agency;

        // Statistiques génériques pour le tableau de bord
        $userCount = User::where('agency_id', $user->agency_id)->count();
        $plotsCount = Plot::where('agency_id', $user->agency_id)->count();
        $clientsCount = Client::where('agency_id', $user->agency_id)->count();
        $salesCount = Sale::where('agency_id', $user->agency_id)->count();

        // Calculs financiers pour le propriétaire (Admin)
        $totalRevenue = 0;
        $totalReceivables = 0;
        $totalExpenses = 0;

        if ($user->canManageFinances()) {
            $totalRevenue = FinancialTransaction::where('agency_id', $user->agency_id)
                ->credit()
                ->sum('amount');

            $totalExpenses = FinancialTransaction::where('agency_id', $user->agency_id)
                ->debit()
                ->sum('amount');

            $totalReceivables = Sale::where('agency_id', $user->agency_id)
                ->where('status', '!=', 'annulee')
                ->sum('balance');
        }

        return view('livewire.dashboard', [
            'userCount' => $userCount,
            'agency' => $agency,
            'plotsCount' => $plotsCount,
            'clientsCount' => $clientsCount,
            'salesCount' => $salesCount,
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'totalReceivables' => $totalReceivables,
        ]);
    }
}
