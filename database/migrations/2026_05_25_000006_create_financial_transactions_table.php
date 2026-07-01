<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Validé par
            $table->string('type', 10); // credit (actif/entrée/recette) ou debit (passif/sortie/dépense)
            $table->string('category', 50); // vente_parcelle, charge_personnel, loyer, dette, charges, investissement, etc.
            $table->string('source', 20)->default('caisse'); // caisse ou banque
            $table->decimal('amount', 15, 2); // Montant
            $table->text('description'); // Libellé descriptif
            $table->timestamp('transaction_date')->useCurrent();
            $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('cascade');
            $table->foreignId('payment_id')->nullable()->constrained('payments')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
