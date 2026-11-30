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
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            
            // Clé unique pour identifier le contenu
            $table->string('page_key')->unique();
            
            // Section pour regrouper les contenus (homepage, about, contact, etc.)
            $table->string('section', 100)->nullable()->index();
            
            // Label descriptif pour l'admin
            $table->string('label');
            
            // Valeur du contenu (texte, HTML, URL image, etc.)
            // Nullable car pour type=media, la valeur sera dans la table media
            $table->text('value')->nullable();
            
            // Type de contenu: text, textarea, html, image, media
            $table->enum('type', ['text', 'textarea', 'html', 'image', 'media'])
                  ->default('text');
            
            // Ordre d'affichage dans la section
            $table->integer('order')->default(0)->index();
            
            // Statut actif/inactif
            $table->boolean('is_active')->default(true)->index();
            
            $table->timestamps();
            
            // Index composites pour améliorer les performances
            $table->index(['section', 'order']);
            $table->index(['section', 'is_active']);
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_contents');
    }
};
