<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoKatet extends Migration
{
    // Krijon tabelen e kateve.
    public function up()
    {
        Schema::create('katet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->string('kati');
            $table->string('pershkrimi')->nullable();
            $table->boolean('hapur')->default(false);
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referenca.
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
        });
    }
 
     // Fshin tabelen e kateve.
     public function down()
     {
        Schema::dropIfExists('katet');
     }
}
