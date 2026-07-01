<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade');
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Qui a enregistré le versement
            $table->decimal('amount', 15, 2); // Montant versé
            $table->timestamp('payment_date')->useCurrent();
            $table->string('payment_method', 50)->default('caisse'); // caisse, banque, mobile_money, chèque
            $table->string('reference_number')->nullable(); // N° de reçu de banque ou de transaction
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
