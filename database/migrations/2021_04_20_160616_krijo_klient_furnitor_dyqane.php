<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoKlientFurnitorDyqane extends Migration
{
    public function up()
    {
        Schema::create('klient_furnitor_dyqane', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_klienti')->nullable();
            $table->foreignId('id_furnitori')->nullable();

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_furnitori')->references('id')->on('furnitoret')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_klienti')->references('id')->on('klientet')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e klient funrnitor dyqane.
    public function down()
    {
        Schema::dropIfExists('klient_furnitor_dyqane');
    }
}
