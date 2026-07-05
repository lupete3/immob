<?php

use App\Livewire\Dashboard;
use App\Livewire\Users\Index as UsersIndex;
use App\Livewire\Users\Form as UserForm;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

// ── Locale switcher ──────────────────────────────────────────────────────────
Route::get('/locale/{locale}', function (string $locale) {
    $supported = ['fr', 'en', 'sw'];
    if (in_array($locale, $supported)) {
        Session::put('locale', $locale);
        App::setLocale($locale);

        if ($user = auth()->user()) {
            $user->update(['locale' => $locale]);
        }
    }
    return back();
})->name('locale.switch');

Route::get('/media/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with($path, '/'), 404);
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('media.public');

// ── Welcome / Home ───────────────────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/parcelles/{reference}', [\App\Http\Controllers\HomeController::class, 'showPlot'])->name('showcase.plot.show');

// ── Page abonnement expiré ───────────────────────────────────────────────────
Route::get('/abonnement-expire', function () {
    return view('subscription.expired');
})->name('subscription.expired');

// ── Routes authentifiées & tenant-protégées ───────────────────────────────────
Route::middleware(['auth', 'verified', 'tenant'])->group(function () {

    // Tableau de bord
    Route::get('/tableau-de-bord', Dashboard::class)->name('dashboard');

    // 🏞️ Gestion des Parcelles
    Route::get('/gestion-parcelles', \App\Livewire\Admin\PlotsManager::class)->name('admin.plots');

    // 👥 Gestion des Clients
    Route::get('/gestion-clients', \App\Livewire\Admin\ClientsManager::class)->name('admin.clients');
    Route::get('/messages-visiteurs', \App\Livewire\Admin\ContactMessagesManager::class)->name('admin.contact-messages');

    // 🤝 Gestion des Ventes
    Route::get('/gestion-ventes', \App\Livewire\Admin\SalesManager::class)->name('admin.sales');

    // 💰 Comptabilité & Finances
    Route::get('/comptabilite-finances', \App\Livewire\Admin\FinancesManager::class)->name('admin.finances');
    Route::get('/suivi-creances', \App\Livewire\Admin\ReceivablesManager::class)->name('admin.receivables');

    // 📄 Téléchargement de documents PDF (reçus & rapports)
    Route::get('/recus/paiement/{payment}', [\App\Http\Controllers\ReceiptController::class, 'downloadReceipt'])->name('receipt.payment');
    Route::get('/rapports/mensuel', [\App\Http\Controllers\ReceiptController::class, 'downloadMonthlyReport'])->name('receipt.monthly-report');
    Route::get('/rapports/creances', [\App\Http\Controllers\ReceiptController::class, 'downloadReceivablesReport'])->name('receivables.report');
    Route::get('/rapports/creances/client/{client}', [\App\Http\Controllers\ReceiptController::class, 'downloadClientReceivableSheet'])->name('receivables.client');

    // ── Utilisateurs (directeur seulement) ───────────────────────────────────
    Route::prefix('utilisateurs')->name('users.')->middleware('role:directeur')->group(function () {
        Route::get('/', UsersIndex::class)->name('index');
        Route::get('/ajouter', UserForm::class)->name('create');
        Route::get('/{user}/modifier', UserForm::class)->name('edit');
    });
});

// ── Espace Super Administrateur ───────────────────────────────────────────────
Route::middleware(['auth', 'role:superadmin', 'tenant'])->prefix('master')->name('admin.')->group(function () {
    Route::get('/tableau-de-bord', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/agences', \App\Livewire\Admin\Agencies::class)->name('agencies');
    Route::get('/personnalisation', \App\Livewire\Admin\HomepageSettings::class)->name('homepage-settings');
});

require __DIR__ . '/settings.php';
