<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFaturatDalese extends Migration
{
    // Krijon tabelen e faturave dalese
    public function up()
    {
        Schema::create('faturat_dalese', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_klienti')->nullable();
            $table->foreignId('id_rezervimi')->nullable();
            $table->foreignId('id_punonjesi')->nullable();
            $table->foreignId('id_dyqani');
            $table->foreignId('id_gjendje');
            $table->foreignId('id_monedhe');
            $table->foreignId('id_tip_pagese')->nullable();
            $table->boolean('eshte_fiskale');
            $table->string('kodi_operatorit')->nullable();
            $table->string('njesia_biznesit')->nullable();
            $table->string('numer_fiskal')->nullable();
            $table->string('iic')->nullable();
            $table->string('fic')->nullable();
            $table->string('eic')->nullable();
            $table->string('link_qrcode_fiskal')->nullable();
            $table->string('status_fiskal')->nullable();
            $table->string('status_mesazh')->nullable();
            $table->double('numer_fature', 12, 2);
            $table->double('nentotal', 12, 2);
            $table->double('nentotal_patvsh', 12, 2);
            $table->double('zbritja_ekstra', 12, 2);
            $table->double('total', 12, 2);
            $table->double('transporti', 12, 2);
            $table->date('data_fatures');
            $table->string('shenime')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_rezervimi')->references('id')->on('rezervimet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_klienti')->references('id')->on('klientet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_gjendje')->references('id')->on('faturat_gjendje')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedhe')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_tip_pagese')->references('id')->on('para_tip_pagese')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e faturave dalese
    public function down()
    {
        Schema::dropIfExists('faturat_dalese');
    }
}
