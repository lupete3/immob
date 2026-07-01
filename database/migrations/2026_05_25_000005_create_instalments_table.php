<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instalments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->decimal('due_amount', 15, 2); // Montant dû pour cette tranche
            $table->date('due_date'); // Date d'échéance
            $table->string('status', 20)->default('en_attente'); // en_attente, paye, en_retard
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instalments');
    }
};
