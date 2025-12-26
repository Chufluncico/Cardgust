<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proyectos_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('proyectos')->onDelete('cascade');
            $table->string('type');        // deck, glossary, gallery…
            $table->string('name');        // nombre visible
            $table->boolean('is_public')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos_items');
    }
};
