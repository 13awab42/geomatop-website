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
        Schema::create('projets', function (Blueprint $table) {
            $table->id();

            $table->string('titre');
            $table->string('slug')->unique()->nullable(); // <-- ajout du slug
            $table->text('description');
            $table->date('date_realisation')->nullable();
            $table->string('meta_title')->nullable();       // <-- ajout meta_title
            $table->string('meta_description')->nullable(); // <-- ajout meta_description
            $table->boolean('actif')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
