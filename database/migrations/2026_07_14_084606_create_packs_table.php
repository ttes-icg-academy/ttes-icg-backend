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
        Schema::create('packs', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // Pack10, Pack20, Pack30, Pack40, Autre
            $table->unsignedInteger('nb_places')->nullable(); // null pour "Autre"
            $table->decimal('prix_total_indicatif', 10, 2)->nullable(); // null pour "Autre"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packs');
    }
};
