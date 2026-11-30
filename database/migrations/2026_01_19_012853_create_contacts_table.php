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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('sujet')->nullable();
            $table->text('message');

            // ✅ NOUVELLE COLONNE
            $table->string('piece_jointe')->nullable();

            $table->ipAddress('ip')->nullable();
            $table->boolean('lu')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
