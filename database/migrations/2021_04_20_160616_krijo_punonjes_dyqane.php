<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoPunonjesDyqane extends Migration
{
    public function up()
    {
        Schema::create('punonjes_dyqane', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_punonjesi');

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e artikujve
    public function down()
    {
        Schema::dropIfExists('punonjes_dyqane');
    }
}
