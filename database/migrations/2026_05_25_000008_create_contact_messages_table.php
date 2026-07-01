<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->onDelete('set null');
            $table->foreignId('plot_id')->nullable()->constrained('plots')->onDelete('set null');
            $table->string('plot_reference', 50)->nullable();
            $table->string('name', 100);
            $table->string('email', 100);
            $table->string('phone', 30);
            $table->string('subject', 150);
            $table->text('message');
            $table->string('source', 30)->default('website');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
