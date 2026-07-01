<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade');
            $table->foreignId('plot_id')->constrained('plots')->onDelete('restrict');
            $table->foreignId('client_id')->constrained('clients')->onDelete('restrict');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // L'agent de vente
            $table->decimal('sale_price', 15, 2); // Prix final de vente
            $table->decimal('amount_paid', 15, 2)->default(0.00); // Montant déjà payé
            $table->decimal('balance', 15, 2); // Solde restant à payer (calculé)
            $table->string('status', 20)->default('partielle'); // complete, partielle, annulee
            $table->timestamp('sold_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
