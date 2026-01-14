<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoArtikujNjesiMatese extends Migration
{
    // Krijon tabelen e njesive matese te artikujve
    public function up()
    {
        Schema::create('artikuj_njesi_matese', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('njesia');
            $table->string('simboli');
            $table->string('kodi');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e njesive matese te artikujve
    public function down()
    {
    Schema::dropIfExists('artikuj_njesi_matese');
    }
}
