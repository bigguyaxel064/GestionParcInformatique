<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('type_biens', function (Blueprint $table) {
            $table->id(); 
            $table->string('nom');
            $table->integer('nombre');
            $table->boolean('valide')->default(false);
            $table->timestamps();
        });

        Schema::create('create_biens', function (Blueprint $table) {
            $table->id();
            $table->string('marque');
            $table->string('modele');
            $table->string('modele_ram')->nullable();
            $table->string('num_serie')->nullable();
            $table->foreignId('type_bien_id')->constrained('type_biens')->onDelete('cascade')->onUpdate('cascade');
            $table->string('capacite_ram')->nullable();
            $table->string('clavier')->nullable();
            $table->string('type_disque_dur')->nullable();
            $table->string('type_licence_w')->nullable();
            $table->string('taille')->nullable();
            $table->integer('quantite')->nullable();
            $table->integer('annee')->nullable();
            $table->string('multifonction')->nullable();
            $table->string('couleur_imp')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('create_biens');
        Schema::dropIfExists('type_biens');

    }

};
