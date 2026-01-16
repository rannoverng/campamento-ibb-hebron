<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camp_id')->constrained()->cascadeOnDelete();
            $table->foreignId('camper_id')->constrained()->cascadeOnDelete();
            $table->dateTime('registered_at');
            $table->enum('status', ['CONFIRMADO','ANULADO'])->default('CONFIRMADO');
            $table->unique(['camp_id', 'camper_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
