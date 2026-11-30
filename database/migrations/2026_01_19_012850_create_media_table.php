<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            $table->string('fichier');
            $table->string('nom_original');
            $table->string('mime_type');
            $table->string('extension', 20);
            $table->unsignedBigInteger('taille');

            $table->enum('type', ['image', 'file'])->default('image');
            $table->string('alt')->nullable();

            // ✅ MÉDIAS GLOBAUX OU LIÉS
            $table->string('mediable_type')->nullable();
            $table->unsignedBigInteger('mediable_id')->nullable();

            $table->boolean('principal')->default(false);
            $table->unsignedInteger('ordre')->default(0);

            $table->timestamps();

            // Index utile
            $table->index(['mediable_type', 'mediable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
