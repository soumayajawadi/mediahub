<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commentaires', function (Blueprint $table) {
            $table->id();
            $table->text('contenu'); // Le texte du commentaire
            
            // ⚠️ LA CORRECTION EST ICI ⚠️
            // On utilise 'contenu_id' et on le lie à la table 'contenus'
            $table->foreignId('contenu_id')->constrained('contenus')->onDelete('cascade');
            
            // Si tu as un auteur (user_id), garde-le :
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commentaires');
    }
};