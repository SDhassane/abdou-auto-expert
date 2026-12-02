<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // On supprime l'ancienne table si elle existe
        Schema::dropIfExists('reservations');

        // On recrée la table avec la bonne structure
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('telephone');
            $table->string('ville');
            $table->string('voiture')->nullable();
            $table->date('date_souhaitee')->nullable();
            $table->string('type_vehicule')->nullable();
            $table->string('pack_id')->nullable();
            $table->string('pack_nom')->nullable();
            $table->string('statut')->default('en_attente');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};