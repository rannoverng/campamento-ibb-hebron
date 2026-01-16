<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camp_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->foreignId('camper_id')->constrained()->cascadeOnDelete();
            $table->dateTime('assigned_at');
            $table->unique(['camp_id','camper_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
