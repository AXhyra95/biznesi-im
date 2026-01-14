<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFaturatDaleseTransaksione extends Migration
{
    // Krijon tabelen e faturave dalese transaksione
    public function up()
    {
        Schema::create('faturat_dalse_transaksione', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_fature');
            $table->foreignId('id_punonjesi')->nullable();
            $table->foreignId('id_tip_pagese');
            $table->double('vlera', 12, 2);
            $table->string('shenime')->nullable();
            $table->date('data_pageses');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_fature')->references('id')->on('faturat_dalese')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_tip_pagese')->references('id')->on('para_tip_pagese')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e faturave dalese transaksione
    public function down()
    {
        Schema::dropIfExists('faturat_dalse_transaksione');
    }
}
