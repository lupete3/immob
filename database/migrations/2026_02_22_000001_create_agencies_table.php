<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
            $table->string('registration_number')->nullable(); // Numéro d'agrément
            $table->string('subscription_status')->default('active'); // active, trial, expired, inactive
            $table->timestamp('subscription_ends_at')->nullable();
            $table->string('currency', 10)->default('USD'); // USD par défaut pour l'agence immobilière
            $table->string('locale', 10)->default('fr');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
