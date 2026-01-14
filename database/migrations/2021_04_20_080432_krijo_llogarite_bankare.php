<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoLlogariteBankare extends Migration
{
    // Krijon tabelen e  llogarive bankare
    public function up()
    {
        Schema::create('para_llogaria_bankare', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_monedha');
            $table->string('emri_bankes');
            $table->string('emri_llogaris');
            $table->string('iban');
            $table->bigInteger('nr_llogaris');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin llogarive bankare
    public function down()
    {
        Schema::dropIfExists('para_llogaria_bankare');
    }
}
