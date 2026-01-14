<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoTipArtikulli extends Migration
{
    // Krijon tabelen e e tipit te artikullit.
    public function up()
    {
        Schema::create('tipi_artikullit', function (Blueprint $table) {
            $table->id();
            $table->string('emri');
            $table->string('kodi');
        });
    }

    // Fshin tabelen e e tipit te artikullit.
    public function down()
    {
    Schema::dropIfExists('tipi_artikullit');
    }
}
