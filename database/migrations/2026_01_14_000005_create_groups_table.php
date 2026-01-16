<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camp_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80); // color
            $table->enum('sex', ['M','F']);
            $table->unsignedInteger('capacity')->nullable();
            $table->timestamps();

            $table->unique(['camp_id','sex','name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
