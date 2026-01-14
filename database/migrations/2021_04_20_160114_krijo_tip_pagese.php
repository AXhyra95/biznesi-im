<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoTipPagese extends Migration
{
    // Krijon tabelen e tipit te pagesave
    public function up()
    {
        Schema::create('para_tip_pagese', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('vlera');
            $table->string('tipi_pageses');
            $table->string('pershkrimi_pageses');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e tipit te pagesave
    public function down()
    {
        Schema::dropIfExists('para_tip_pagese');
    }
}
