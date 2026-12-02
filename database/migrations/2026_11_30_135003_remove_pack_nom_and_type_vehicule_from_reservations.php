<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            // On supprime les colonnes inutiles
            $table->dropColumn(['pack_nom', 'type_vehicule']);
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            // En cas d'annulation, on les remet
            $table->string('pack_nom')->nullable();
            $table->string('type_vehicule')->nullable();
        });
    }
};