<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureTenant — vérifie que l'utilisateur est lié à une agence active
 * et que son abonnement est valide. Configure aussi la locale et la devise.
 */
class EnsureTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, __('auth.unauthorized'));
        }

        // Le superadmin n'est rattaché à aucune agence
        if ($user->isSuperAdmin()) {
            view()->share('currentUser', $user);
            view()->share('currentAgency', null);
            view()->share('currency', 'USD');
            return $next($request);
        }

        if (!$user->agency_id) {
            abort(403, __('auth.no_agency'));
        }

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', __('auth.account_disabled'));
        }

        // Charger l'agence en mémoire (évite les N+1)
        $agency = $user->load('agency')->agency;

        if (!$agency || $agency->subscription_status === 'expired') {
            return redirect()->route('subscription.expired');
        }

        // Appliquer la locale : priorité session → utilisateur → agence → config
        $locale = session('locale') ?? $user->locale ?? $agency->locale ?? config('app.locale');
        App::setLocale($locale);

        $currency = $agency->currency ?: 'USD';

        view()->share('currentAgency', $agency);
        view()->share('currentUser', $user);
        view()->share('currency', $currency);

        return $next($request);
    }
}
