<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoStatusRezervimi extends Migration
{
    // Krijon tabelen e statusit te rezervimit.
    public function up()
    {
        Schema::create('status_rezervimi', function (Blueprint $table) {
            $table->id();
            $table->string('statusi');
        });
    }

    // Fshin tabelen e statusit te rezervimit.
    public function down()
    {
        Schema::dropIfExists('status_rezervimi');
    }
}
