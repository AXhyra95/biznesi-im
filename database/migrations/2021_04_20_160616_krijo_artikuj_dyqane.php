<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoArtikujDyqane extends Migration
{
    // Krijon tabelen e dyqaneve.
    public function up()
    {
        Schema::create('artikuj_dyqane', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_artikulli');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_artikulli')->references('id')->on('artikujt')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e artikujve
    public function down()
    {
        Schema::dropIfExists('dyqanet');
    }
}
