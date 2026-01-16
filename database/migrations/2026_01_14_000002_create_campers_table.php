<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('campers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->string('dni', 20)->nullable()->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 120);
            $table->date('birth_date');
            $table->enum('sex', ['M','F']);
            $table->boolean('believer')->default(true);
            $table->enum('education_level', ['PRIMARIA','SECUNDARIA','TECNICO','UNIVERSITARIO','POSGRADO','OTRO']);
            $table->string('phone', 30)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campers');
    }
};
