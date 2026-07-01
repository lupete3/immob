<?php

namespace App\Livewire\Admin;

use App\Models\Agency;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('app.master_dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $totalAgencies = Agency::count();
        $activeAgencies = Agency::where('subscription_status', 'active')->count();
        $expiredAgencies = Agency::where('subscription_status', 'expired')->count();
        $trialAgencies = Agency::where('subscription_status', 'trial')->count();
        $inactiveAgencies = Agency::where('subscription_status', 'inactive')->count();

        $totalUsers = User::count();

        // Agences récentes
        $recentAgencies = Agency::latest()->take(5)->get();

        // Abonnements expirant dans les 30 prochains jours
        $expiringSoon = Agency::where('subscription_ends_at', '<=', now()->addDays(30))
            ->where('subscription_ends_at', '>=', now())
            ->where('subscription_status', '!=', 'expired')
            ->get();

        return view('livewire.admin.dashboard', [
            'totalAgencies' => $totalAgencies,
            'activeAgencies' => $activeAgencies,
            'expiredAgencies' => $expiredAgencies,
            'trialAgencies' => $trialAgencies,
            'inactiveAgencies' => $inactiveAgencies,
            'totalUsers' => $totalUsers,
            'recentAgencies' => $recentAgencies,
            'expiringSoon' => $expiringSoon,
        ]);
    }
}
